<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\DocumentAttachment;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\DocumentNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $clientId = (string) $request->query('client_id', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $invoices = Invoice::with(['client', 'project'])
            ->when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"))
                        ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($clientId !== '' && ! $user->isClient(), fn ($q) => $q->where('client_id', $clientId))
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('issue_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('issue_date', '<=', $dateTo))
            ->latest('issue_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $clients = $user->isClient() ? collect() : Client::orderBy('company_name')->get();

        return view('invoices.index', compact('invoices', 'clients', 'search', 'status', 'clientId', 'dateFrom', 'dateTo'));
    }

    public function create(Request $request): View
    {
        $clients = Client::orderBy('company_name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        $selectedProject = $request->query('project_id') ? Project::find($request->query('project_id')) : null;

        $invoice = new Invoice([
            'invoice_number' => DocumentNumberService::nextInvoiceNumber(),
            'issue_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(14)->format('Y-m-d'),
            'tax_rate' => 11,
            'discount_amount' => 0,
            'status' => 'draft',
            'client_id' => $selectedProject?->client_id,
            'project_id' => $selectedProject?->id,
            'terms' => 'Pembayaran melalui transfer bank BCA a.n. Teras Buzzer. Mohon cantumkan nomor invoice pada berita transfer.',
        ]);

        $catalogItems = $this->getCatalogItems();

        return view('invoices.form', compact('invoice', 'clients', 'projects', 'catalogItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateInvoice($request);

        $invoice = DB::transaction(function () use ($data) {
            $calc = $this->calculateTotals($data);

            $invoice = Invoice::create([
                'invoice_number' => $data['invoice_number'],
                'client_id' => $data['client_id'],
                'project_id' => $data['project_id'] ?: null,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'subtotal' => $calc['subtotal'],
                'discount_amount' => $calc['discount'],
                'tax_rate' => $calc['taxRate'],
                'tax_amount' => $calc['taxAmount'],
                'total_amount' => $calc['total'],
                'paid_amount' => 0,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'terms' => $data['terms'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($calc['items'] as $idx => $item) {
                $invoice->items()->create($item + ['sort_order' => $idx + 1]);
            }

            ActivityLogger::revision('invoice', $invoice->id, 'created', "Invoice {$invoice->invoice_number} dibuat dengan total Rp" . number_format($invoice->total_amount, 0, ',', '.'));
            ActivityLogger::log('create', 'Invoice', "Membuat invoice {$invoice->invoice_number}.");

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Invoice $invoice): View
    {
        $this->authorizeClientAccess($invoice);
        $invoice->load(['client', 'project', 'items', 'payments.recorder', 'attachments.uploader', 'revisions.user', 'creator']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $clients = Client::orderBy('company_name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        $invoice->load('items');

        $catalogItems = $this->getCatalogItems();

        return view('invoices.form', compact('invoice', 'clients', 'projects', 'catalogItems'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $this->validateInvoice($request, $invoice->id);

        DB::transaction(function () use ($data, $invoice) {
            $oldTotal = (float) $invoice->total_amount;
            $oldStatus = $invoice->status;
            $calc = $this->calculateTotals($data);

            $invoice->update([
                'invoice_number' => $data['invoice_number'],
                'client_id' => $data['client_id'],
                'project_id' => $data['project_id'] ?: null,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'subtotal' => $calc['subtotal'],
                'discount_amount' => $calc['discount'],
                'tax_rate' => $calc['taxRate'],
                'tax_amount' => $calc['taxAmount'],
                'total_amount' => $calc['total'],
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'terms' => $data['terms'] ?? null,
            ]);

            $invoice->items()->delete();
            foreach ($calc['items'] as $idx => $item) {
                $invoice->items()->create($item + ['sort_order' => $idx + 1]);
            }

            ActivityLogger::revision('invoice', $invoice->id, 'updated', "Invoice {$invoice->invoice_number} diperbarui.", [
                'old_total' => $oldTotal,
                'new_total' => $calc['total'],
                'old_status' => $oldStatus,
                'new_status' => $data['status'],
            ]);
            ActivityLogger::log('update', 'Invoice', "Memperbarui invoice {$invoice->invoice_number}.");

            if ($data['status'] === 'paid') {
                $this->ensureBastGenerated($invoice);
            }
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $number = $invoice->invoice_number;
        $invoice->delete();
        ActivityLogger::log('delete', 'Invoice', "Menghapus invoice {$number}.");

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dihapus.');
    }

    public function recordPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $remaining = $invoice->remainingAmount();

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:60'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ((float) $data['amount'] > $remaining && $remaining > 0) {
            return back()->withErrors(['amount' => 'Nominal pembayaran melebihi sisa tagihan (Rp' . number_format($remaining, 0, ',', '.') . ').']);
        }

        DB::transaction(function () use ($data, $invoice) {
            $invoice->payments()->create([
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => Auth::id(),
            ]);

            $newPaid = (float) $invoice->payments()->sum('amount');
            $newStatus = $newPaid >= (float) $invoice->total_amount ? 'paid' : 'partial';

            $invoice->update([
                'paid_amount' => $newPaid,
                'status' => $newStatus,
            ]);

            if ($newStatus === 'paid') {
                $this->ensureBastGenerated($invoice);
            }

            ActivityLogger::revision('invoice', $invoice->id, 'payment', 'Mencatat pembayaran sebesar Rp' . number_format((float) $data['amount'], 0, ',', '.') . " ({$data['payment_method']}).");
            ActivityLogger::log('payment', 'Invoice', "Mencatat pembayaran untuk {$invoice->invoice_number} sebesar Rp" . number_format((float) $data['amount'], 0, ',', '.'));
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function updateStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(Invoice::STATUSES))],
        ]);

        $old = $invoice->status;
        $invoice->update(['status' => $data['status']]);

        if ($data['status'] === 'paid') {
            $this->ensureBastGenerated($invoice);
        }

        ActivityLogger::revision('invoice', $invoice->id, 'status_changed', "Status diubah dari {$old} menjadi {$data['status']}.");
        ActivityLogger::log('status', 'Invoice', "Mengubah status invoice {$invoice->invoice_number} ke {$invoice->statusLabel()}.");

        return back()->with('success', 'Status invoice berhasil diperbarui.');
    }

    private function ensureBastGenerated(Invoice $invoice): void
    {
        if (\App\Models\Bast::where('invoice_id', $invoice->id)->exists()) {
            return;
        }

        $invoice->loadMissing(['client', 'project', 'items']);

        $bast = \App\Models\Bast::create([
            'bast_number' => \App\Services\DocumentNumberService::nextBastNumber(),
            'client_id' => $invoice->client_id,
            'project_id' => $invoice->project_id,
            'invoice_id' => $invoice->id,
            'handover_date' => now()->toDateString(),
            'first_party_name' => Auth::user()?->name ?? 'Admin Teras Buzzer Indonesia',
            'first_party_position' => 'Project Manager',
            'first_party_company' => 'Teras Buzzer Indonesia',
            'second_party_name' => $invoice->client?->pic_name ?: ($invoice->client?->company_name ?? 'Klien'),
            'second_party_position' => 'PIC Klien',
            'second_party_company' => $invoice->client?->company_name ?? 'Klien',
            'summary' => "Serah terima hasil pekerjaan berdasarkan pelunasan invoice {$invoice->invoice_number}.",
            'status' => 'approved',
            'notes' => "BAST otomatis diterbitkan setelah pelunasan invoice {$invoice->invoice_number}.",
            'created_by' => Auth::id(),
        ]);

        foreach ($invoice->items as $item) {
            $bast->items()->create([
                'item_name' => $item->description,
                'specification' => 'Sesuai invoice ' . $invoice->invoice_number,
                'quantity' => $item->quantity,
                'unit' => $item->unit ?? 'Paket',
                'condition' => 'Baik & Sesuai',
            ]);
        }

        ActivityLogger::revision('bast', $bast->id, 'created', "BAST {$bast->bast_number} dibuat otomatis dari pelunasan {$invoice->invoice_number}.");
        ActivityLogger::log('create', 'BAST', "Menerbitkan BAST otomatis {$bast->bast_number} untuk invoice {$invoice->invoice_number}.");
    }

    public function saveSignature(Request $request, Invoice $invoice): RedirectResponse
    {
        $this->authorizeClientAccess($invoice);

        $data = $request->validate([
            'signature_data' => ['required', 'string', 'starts_with:data:image/'],
            'signed_by' => ['required', 'string', 'max:120'],
        ]);

        $invoice->update([
            'signature_data' => $data['signature_data'],
            'signed_by' => $data['signed_by'],
            'signed_at' => now(),
        ]);

        ActivityLogger::revision('invoice', $invoice->id, 'signed', "Tanda tangan digital disimpan oleh {$data['signed_by']}.");
        ActivityLogger::log('sign', 'Invoice', "Menandatangani invoice {$invoice->invoice_number} secara digital.");

        return back()->with('success', 'Tanda tangan digital berhasil disimpan.');
    }

    public function uploadAttachment(Request $request, Invoice $invoice): RedirectResponse
    {
        $request->validate([
            'attachment' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('attachments/invoices', 'public');

        DocumentAttachment::create([
            'document_type' => 'invoice',
            'document_id' => $invoice->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        ActivityLogger::revision('invoice', $invoice->id, 'attachment_added', "Mengunggah dokumen pendukung: {$file->getClientOriginalName()}.");
        ActivityLogger::log('upload', 'Invoice', "Mengunggah lampiran pada {$invoice->invoice_number}.");

        return back()->with('success', 'Dokumen pendukung berhasil diunggah.');
    }

    public function deleteAttachment(Invoice $invoice, DocumentAttachment $attachment): RedirectResponse
    {
        if ($attachment->document_type !== 'invoice' || $attachment->document_id !== $invoice->id) {
            abort(404);
        }

        Storage::disk('public')->delete($attachment->file_path);
        $name = $attachment->original_name;
        $attachment->delete();

        ActivityLogger::revision('invoice', $invoice->id, 'attachment_deleted', "Menghapus dokumen pendukung: {$name}.");

        return back()->with('success', 'Dokumen pendukung berhasil dihapus.');
    }

    public function pdf(Invoice $invoice): Response
    {
        $this->authorizeClientAccess($invoice);
        $invoice->load(['client', 'project', 'items', 'payments']);

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4', 'portrait');
        $filename = str_replace(['/', '\\'], '-', $invoice->invoice_number) . '.pdf';

        ActivityLogger::log('pdf', 'Invoice', "Mengunduh PDF invoice {$invoice->invoice_number}.");

        return $pdf->download($filename);
    }

    private function authorizeClientAccess(Invoice $invoice): void
    {
        $user = Auth::user();
        if ($user->isClient() && $invoice->client_id !== $user->client_id) {
            abort(403, 'Anda hanya dapat mengakses invoice milik perusahaan Anda.');
        }
    }

    private function validateInvoice(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:invoices,invoice_number' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'invoice_number' => ['required', 'string', 'max:60', $uniqueRule],
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:' . implode(',', array_keys(Invoice::STATUSES))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'terms' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.unit' => ['required', 'string', 'max:40'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);
    }

    private function calculateTotals(array $data): array
    {
        $subtotal = 0;
        $items = [];

        foreach ($data['items'] as $item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];
            $lineTotal = round($qty * $price, 2);
            $subtotal += $lineTotal;

            $items[] = [
                'description' => $item['description'],
                'unit' => $item['unit'],
                'quantity' => $qty,
                'unit_price' => $price,
                'total' => $lineTotal,
            ];
        }

        $discount = min($subtotal, (float) ($data['discount_amount'] ?? 0));
        $taxRate = (float) ($data['tax_rate'] ?? 0);
        $taxable = max(0, $subtotal - $discount);
        $taxAmount = round($taxable * ($taxRate / 100), 2);
        $total = round($taxable + $taxAmount, 2);

        return compact('items', 'subtotal', 'discount', 'taxRate', 'taxAmount', 'total');
    }

    private function getCatalogItems(): array
    {
        $services = Service::with(['packages' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $items = [];
        foreach ($services as $service) {
            foreach ($service->packages as $pkg) {
                $items[] = [
                    'service' => $service->name,
                    'label' => $service->name . ' — ' . $pkg->name,
                    'platform' => $pkg->platform ?: $service->platform,
                    'price' => (float) ($pkg->price ?? 0),
                    'description' => $pkg->description ?: $service->description,
                ];
            }
        }

        return $items;
    }
}
