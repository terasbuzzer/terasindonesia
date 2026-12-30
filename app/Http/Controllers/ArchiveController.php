<?php

namespace App\Http\Controllers;

use App\Models\Bast;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $type = (string) $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));
        $clientId = (string) $request->query('client_id', '');
        $projectId = (string) $request->query('project_id', '');
        $status = (string) $request->query('status', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $invoices = collect();
        $basts = collect();

        if ($type === 'all' || $type === 'invoice') {
            $invoices = Invoice::with(['client', 'project'])
                ->when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('invoice_number', 'like', "%{$search}%")
                            ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"))
                            ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$search}%"));
                    });
                })
                ->when($clientId !== '' && ! $user->isClient(), fn ($q) => $q->where('client_id', $clientId))
                ->when($projectId !== '', fn ($q) => $q->where('project_id', $projectId))
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->when($dateFrom !== '', fn ($q) => $q->whereDate('issue_date', '>=', $dateFrom))
                ->when($dateTo !== '', fn ($q) => $q->whereDate('issue_date', '<=', $dateTo))
                ->latest('issue_date')
                ->get();
        }

        if ($type === 'all' || $type === 'bast') {
            $basts = Bast::with(['client', 'project'])
                ->when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('bast_number', 'like', "%{$search}%")
                            ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"))
                            ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$search}%"));
                    });
                })
                ->when($clientId !== '' && ! $user->isClient(), fn ($q) => $q->where('client_id', $clientId))
                ->when($projectId !== '', fn ($q) => $q->where('project_id', $projectId))
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->when($dateFrom !== '', fn ($q) => $q->whereDate('handover_date', '>=', $dateFrom))
                ->when($dateTo !== '', fn ($q) => $q->whereDate('handover_date', '<=', $dateTo))
                ->latest('handover_date')
                ->get();
        }

        $clients = $user->isClient() ? collect() : Client::orderBy('company_name')->get();
        $projects = Project::when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
            ->orderBy('name')
            ->get();

        return view('archive.index', compact(
            'invoices',
            'basts',
            'clients',
            'projects',
            'type',
            'search',
            'clientId',
            'projectId',
            'status',
            'dateFrom',
            'dateTo'
        ));
    }
}
