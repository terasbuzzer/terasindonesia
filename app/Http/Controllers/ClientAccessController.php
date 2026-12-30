<?php

namespace App\Http\Controllers;

use App\Models\Bast;
use App\Models\Client;
use App\Models\Invoice;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ClientAccessController extends Controller
{
    public function showForm(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('client_access_id')) {
            return redirect()->route('client-portal.index');
        }

        return view('client_portal.access');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'access_code' => ['required', 'string', 'max:40'],
        ]);

        return $this->loginWithCode($request, strtoupper(trim($data['access_code'])));
    }

    public function accessByLink(Request $request, string $code): RedirectResponse
    {
        return $this->loginWithCode($request, strtoupper(trim($code)));
    }

    public function portal(Request $request): View
    {
        /** @var Client $client */
        $client = $request->attributes->get('portal_client');
        $search = trim((string) $request->query('q', ''));

        $invoices = $client->invoices()
            ->with('project')
            ->when($search !== '', fn ($q) => $q->where('invoice_number', 'like', "%{$search}%"))
            ->latest('issue_date')
            ->get();

        $basts = $client->basts()
            ->with(['project', 'invoice'])
            ->whereHas('invoice', fn ($q) => $q->where('status', 'paid'))
            ->when($search !== '', fn ($q) => $q->where('bast_number', 'like', "%{$search}%"))
            ->latest('handover_date')
            ->get();

        $projects = $client->projects()->latest()->get();

        $totalTransaction = $invoices->where('status', '!=', 'cancelled')->sum('total_amount');
        $totalPaid = $invoices->where('status', '!=', 'cancelled')->sum('paid_amount');
        $totalOutstanding = max(0, (float) $totalTransaction - (float) $totalPaid);

        return view('client_portal.index', compact(
            'client',
            'invoices',
            'basts',
            'projects',
            'search',
            'totalTransaction',
            'totalPaid',
            'totalOutstanding'
        ));
    }

    public function showInvoice(Request $request, Invoice $invoice): View
    {
        /** @var Client $client */
        $client = $request->attributes->get('portal_client');
        if ($invoice->client_id !== $client->id) {
            abort(403, 'Anda hanya dapat melihat invoice milik perusahaan Anda.');
        }

        $invoice->load(['client', 'project', 'items', 'payments', 'attachments']);

        return view('client_portal.invoice', compact('client', 'invoice'));
    }

    public function pdfInvoice(Request $request, Invoice $invoice): Response
    {
        /** @var Client $client */
        $client = $request->attributes->get('portal_client');
        if ($invoice->client_id !== $client->id) {
            abort(403, 'Anda hanya dapat mengunduh invoice milik perusahaan Anda.');
        }

        $invoice->load(['client', 'project', 'items', 'payments']);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4', 'portrait');
        $filename = str_replace(['/', '\\'], '-', $invoice->invoice_number) . '.pdf';

        ActivityLogger::log('pdf', 'ClientPortal', "Klien {$client->company_name} mengunduh PDF invoice {$invoice->invoice_number}.");

        return $pdf->download($filename);
    }

    public function showBast(Request $request, Bast $bast): View
    {
        /** @var Client $client */
        $client = $request->attributes->get('portal_client');
        if ($bast->client_id !== $client->id) {
            abort(403, 'Anda hanya dapat melihat BAST milik perusahaan Anda.');
        }

        $bast->load(['client', 'project', 'invoice', 'items', 'attachments']);
        if ($bast->invoice && $bast->invoice->status !== 'paid') {
            abort(403, 'BAST hanya tersedia setelah pembayaran invoice lunas.');
        }

        return view('client_portal.bast', compact('client', 'bast'));
    }

    public function pdfBast(Request $request, Bast $bast): Response
    {
        /** @var Client $client */
        $client = $request->attributes->get('portal_client');
        if ($bast->client_id !== $client->id) {
            abort(403, 'Anda hanya dapat mengunduh BAST milik perusahaan Anda.');
        }

        $bast->load(['client', 'project', 'invoice', 'items']);
        $pdf = Pdf::loadView('pdf.bast', compact('bast'))->setPaper('a4', 'portrait');
        $filename = str_replace(['/', '\\'], '-', $bast->bast_number) . '.pdf';

        ActivityLogger::log('pdf', 'ClientPortal', "Klien {$client->company_name} mengunduh PDF BAST {$bast->bast_number}.");

        return $pdf->download($filename);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['client_access_id', 'client_access_code']);

        return redirect()->route('client-access.form')->with('success', 'Sesi portal klien telah ditutup.');
    }

    private function loginWithCode(Request $request, string $code): RedirectResponse
    {
        $client = Client::where('access_code', $code)->first();

        if (! $client) {
            return redirect()->route('client-access.form')
                ->withErrors(['access_code' => 'Kode akses tidak ditemukan atau tidak valid.'])
                ->withInput();
        }

        $request->session()->put('client_access_id', $client->id);
        $request->session()->put('client_access_code', $client->access_code);

        ActivityLogger::log('client_access', 'ClientPortal', "Klien {$client->company_name} masuk menggunakan kode {$client->access_code}.");

        return redirect()->route('client-portal.index');
    }
}
