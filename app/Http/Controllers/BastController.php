<?php

namespace App\Http\Controllers;

use App\Models\Bast;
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

class BastController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $clientId = (string) $request->query('client_id', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $basts = Bast::with(['client', 'project', 'invoice'])
            ->whereHas('invoice', fn ($q) => $q->where('status', 'paid'))
            ->when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('bast_number', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"))
                        ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($clientId !== '' && ! $user->isClient(), fn ($q) => $q->where('client_id', $clientId))
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('handover_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('handover_date', '<=', $dateTo))
            ->latest('handover_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $clients = $user->isClient() ? collect() : Client::orderBy('company_name')->get();

        return view('basts.index', compact('basts', 'clients', 'search', 'status', 'clientId', 'dateFrom', 'dateTo'));
    }

    public function create(Request $request): View
    {
        $clients = Client::orderBy('company_name')->get();
        $projects = Project::with(['client', 'invoices.items'])->orderBy('name')->get();
        $invoices = Invoice::with(['client', 'project'])->where('status', 'paid')->latest()->get();

        $selectedProject = $request->query('project_id')
            ? Project::with(['client', 'invoices.items'])->find($request->query('project_id'))
            : null;

        $prefillItems = [];
        if ($selectedProject) {
            foreach ($selectedProject->invoices as $inv) {
                foreach ($inv->items as $item) {
                    $prefillItems[] = [
                        'item_name' => $item->description,
                        'specification' => 'Sesuai scope pekerjaan proyek ' . $selectedProject->name,
                        'quantity' => (float) $item->quantity,
                        'unit' => $item->unit,
                        'condition' => 'Baik & Sesuai',
                        'notes' => '',
                    ];
                }
            }
            if (empty($prefillItems)) {
                $prefillItems[] = [
                    'item_name' => $selectedProject->name,
                    'specification' => $selectedProject->description ?? 'Deliverable proyek digital campaign',
                    'quantity' => 1,
                    'unit' => 'Paket',
                    'condition' => 'Baik & Sesuai',
                    'notes' => '',
                ];
            }
        }

        $bast = new Bast([
            'bast_number' => DocumentNumberService::nextBastNumber(),
            'handover_date' => now()->format('Y-m-d'),
            'client_id' => $selectedProject?->client_id,
            'project_id' => $selectedProject?->id,
            'invoice_id' => $selectedProject?->invoices->first()?->id,
            'first_party_name' => Auth::user()->name,
            'first_party_position' => 'Project Manager',
            'first_party_company' => 'Teras Buzzer',
            'second_party_name' => $selectedProject?->client?->pic_name ?? '',
            'second_party_position' => 'PIC Klien',
            'second_party_company' => $selectedProject?->client?->company_name ?? '',
            'summary' => $selectedProject
                ? "Serah terima hasil pekerjaan proyek \"{$selectedProject->name}\" ({$selectedProject->code}) beserta seluruh laporan dan deliverable yang disepakati."
                : '',
            'condition_status' => 'baik',
            'status' => 'draft',
        ]);

        $catalogItems = $this->getCatalogItems();

        return view('basts.form', compact('bast', 'clients', 'projects', 'invoices', 'prefillItems', 'catalogItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBast($request);

        $bast = DB::transaction(function () use ($data) {
            $bast = Bast::create([
                'bast_number' => $data['bast_number'],
                'client_id' => $data['client_id'],
                'project_id' => $data['project_id'] ?: null,
                'invoice_id' => $data['invoice_id'] ?: null,
                'handover_date' => $data['handover_date'],
                'first_party_name' => $data['first_party_name'],
                'first_party_position' => $data['first_party_position'],
                'first_party_company' => $data['first_party_company'],
                'second_party_name' => $data['second_party_name'],
                'second_party_position' => $data['second_party_position'],
                'second_party_company' => $data['second_party_company'],
                'summary' => $data['summary'] ?? null,
                'condition_status' => $data['condition_status'],
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'],
                'created_by' => Auth::id(),
            ]);

            foreach ($data['items'] as $idx => $item) {
                $bast->items()->create([
                    'item_name' => $item['item_name'],
                    'specification' => $item['specification'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'condition' => $item['condition'],
                    'notes' => $item['notes'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }

            ActivityLogger::revision('bast', $bast->id, 'created', "BAST {$bast->bast_number} dibuat.");
            ActivityLogger::log('create', 'BAST', "Membuat BAST {$bast->bast_number}.");

            return $bast;
        });

        return redirect()->route('basts.show', $bast)->with('success', 'Dokumen BAST berhasil dibuat.');
    }

    public function show(Bast $bast): View
    {
        $this->authorizeClientAccess($bast);
        $bast->load(['client', 'project', 'invoice', 'items', 'attachments.uploader', 'revisions.user', 'creator']);

        return view('basts.show', compact('bast'));
    }

    public function edit(Bast $bast): View
    {
        $clients = Client::orderBy('company_name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        $invoices = Invoice::with(['client', 'project'])->where('status', 'paid')->latest()->get();
        $bast->load('items');
        $prefillItems = [];

        $catalogItems = $this->getCatalogItems();

        return view('basts.form', compact('bast', 'clients', 'projects', 'invoices', 'prefillItems', 'catalogItems'));
    }

    public function update(Request $request, Bast $bast): RedirectResponse
    {
        $data = $this->validateBast($request, $bast->id);

        DB::transaction(function () use ($data, $bast) {
            $oldStatus = $bast->status;

            $bast->update([
                'bast_number' => $data['bast_number'],
                'client_id' => $data['client_id'],
                'project_id' => $data['project_id'] ?: null,
                'invoice_id' => $data['invoice_id'] ?: null,
                'handover_date' => $data['handover_date'],
                'first_party_name' => $data['first_party_name'],
                'first_party_position' => $data['first_party_position'],
                'first_party_company' => $data['first_party_company'],
                'second_party_name' => $data['second_party_name'],
                'second_party_position' => $data['second_party_position'],
                'second_party_company' => $data['second_party_company'],
                'summary' => $data['summary'] ?? null,
                'condition_status' => $data['condition_status'],
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'],
            ]);

            $bast->items()->delete();
            foreach ($data['items'] as $idx => $item) {
                $bast->items()->create([
                    'item_name' => $item['item_name'],
                    'specification' => $item['specification'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'condition' => $item['condition'],
                    'notes' => $item['notes'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }

            ActivityLogger::revision('bast', $bast->id, 'updated', "BAST {$bast->bast_number} diperbarui.", [
                'old_status' => $oldStatus,
                'new_status' => $data['status'],
            ]);
            ActivityLogger::log('update', 'BAST', "Memperbarui BAST {$bast->bast_number}.");
        });

        return redirect()->route('basts.show', $bast)->with('success', 'Dokumen BAST berhasil diperbarui.');
    }

    public function destroy(Bast $bast): RedirectResponse
    {
        $number = $bast->bast_number;
        $bast->delete();
        ActivityLogger::log('delete', 'BAST', "Menghapus BAST {$number}.");

        return redirect()->route('basts.index')->with('success', 'Dokumen BAST berhasil dihapus.');
    }

    public function saveSignature(Request $request, Bast $bast): RedirectResponse
    {
        $this->authorizeClientAccess($bast);

        $data = $request->validate([
            'party' => ['required', 'in:first,second'],
            'signature_data' => ['required', 'string', 'starts_with:data:image/'],
        ]);

        if (Auth::user()->isClient() && $data['party'] !== 'second') {
            abort(403, 'Klien hanya dapat menandatangani sebagai Pihak Kedua.');
        }

        if ($data['party'] === 'first') {
            $bast->first_party_signature = $data['signature_data'];
            $partyLabel = 'Pihak Pertama (' . $bast->first_party_name . ')';
        } else {
            $bast->second_party_signature = $data['signature_data'];
            $partyLabel = 'Pihak Kedua (' . $bast->second_party_name . ')';
        }

        if ($bast->first_party_signature && $bast->second_party_signature) {
            $bast->status = 'signed';
            $bast->signed_at = now();
        }

        $bast->save();

        ActivityLogger::revision('bast', $bast->id, 'signed', "Tanda tangan digital disimpan untuk {$partyLabel}.");
        ActivityLogger::log('sign', 'BAST', "Menandatangani BAST {$bast->bast_number} ({$partyLabel}).");

        return back()->with('success', "Tanda tangan {$partyLabel} berhasil disimpan.");
    }

    public function uploadAttachment(Request $request, Bast $bast): RedirectResponse
    {
        $request->validate([
            'attachment' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('attachments/basts', 'public');

        DocumentAttachment::create([
            'document_type' => 'bast',
            'document_id' => $bast->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        ActivityLogger::revision('bast', $bast->id, 'attachment_added', "Mengunggah dokumen pendukung: {$file->getClientOriginalName()}.");
        ActivityLogger::log('upload', 'BAST', "Mengunggah lampiran pada {$bast->bast_number}.");

        return back()->with('success', 'Dokumen pendukung berhasil diunggah.');
    }

    public function deleteAttachment(Bast $bast, DocumentAttachment $attachment): RedirectResponse
    {
        if ($attachment->document_type !== 'bast' || $attachment->document_id !== $bast->id) {
            abort(404);
        }

        Storage::disk('public')->delete($attachment->file_path);
        $name = $attachment->original_name;
        $attachment->delete();

        ActivityLogger::revision('bast', $bast->id, 'attachment_deleted', "Menghapus dokumen pendukung: {$name}.");

        return back()->with('success', 'Dokumen pendukung berhasil dihapus.');
    }

    public function pdf(Bast $bast): Response
    {
        $this->authorizeClientAccess($bast);
        $bast->load(['client', 'project', 'invoice', 'items']);

        $pdf = Pdf::loadView('pdf.bast', compact('bast'))->setPaper('a4', 'portrait');
        $filename = str_replace(['/', '\\'], '-', $bast->bast_number) . '.pdf';

        ActivityLogger::log('pdf', 'BAST', "Mengunduh PDF BAST {$bast->bast_number}.");

        return $pdf->download($filename);
    }

    private function authorizeClientAccess(Bast $bast): void
    {
        $user = Auth::user();
        if ($user->isClient() && $bast->client_id !== $user->client_id) {
            abort(403, 'Anda hanya dapat mengakses BAST milik perusahaan Anda.');
        }
    }

    private function validateBast(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:basts,bast_number' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'bast_number' => ['required', 'string', 'max:60', $uniqueRule],
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'handover_date' => ['required', 'date'],
            'first_party_name' => ['required', 'string', 'max:120'],
            'first_party_position' => ['required', 'string', 'max:120'],
            'first_party_company' => ['required', 'string', 'max:150'],
            'second_party_name' => ['required', 'string', 'max:120'],
            'second_party_position' => ['required', 'string', 'max:120'],
            'second_party_company' => ['required', 'string', 'max:150'],
            'summary' => ['nullable', 'string', 'max:3000'],
            'condition_status' => ['required', 'in:' . implode(',', array_keys(Bast::CONDITIONS))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:' . implode(',', array_keys(Bast::STATUSES))],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.specification' => ['nullable', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['required', 'string', 'max:40'],
            'items.*.condition' => ['required', 'string', 'max:60'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);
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
