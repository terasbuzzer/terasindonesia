<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bast;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $invoiceQuery = Invoice::query();
        $bastQuery = Bast::query();
        $projectQuery = Project::query();

        if ($user->isClient()) {
            $clientId = $user->client_id ?? 0;
            $invoiceQuery->where('client_id', $clientId);
            $bastQuery->where('client_id', $clientId);
            $projectQuery->where('client_id', $clientId);
        }

        $totalInvoices = (clone $invoiceQuery)->count();
        $paidInvoices = (clone $invoiceQuery)->where('status', 'paid')->count();
        $unpaidInvoices = (clone $invoiceQuery)
            ->whereIn('status', ['draft', 'sent', 'pending', 'partial', 'overdue'])
            ->count();
        $overdueInvoices = (clone $invoiceQuery)->where('status', 'overdue')->count();

        $totalTransactionAmount = (clone $invoiceQuery)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
        $totalPaidAmount = (clone $invoiceQuery)
            ->where('status', '!=', 'cancelled')
            ->sum('paid_amount');
        $totalOutstandingAmount = max(0, (float) $totalTransactionAmount - (float) $totalPaidAmount);

        $totalBasts = (clone $bastQuery)->count();
        $signedBasts = (clone $bastQuery)->where('status', 'signed')->count();
        $totalProjects = (clone $projectQuery)->count();
        $totalClients = $user->isClient() ? 1 : Client::count();

        $recentInvoices = (clone $invoiceQuery)
            ->with(['client', 'project'])
            ->latest()
            ->take(5)
            ->get();

        $recentBasts = (clone $bastQuery)
            ->with(['client', 'project'])
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->when($user->isClient(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('created_at')
            ->take(8)
            ->get();

        return view('dashboard.index', compact(
            'totalInvoices',
            'paidInvoices',
            'unpaidInvoices',
            'overdueInvoices',
            'totalTransactionAmount',
            'totalPaidAmount',
            'totalOutstandingAmount',
            'totalBasts',
            'signedBasts',
            'totalProjects',
            'totalClients',
            'recentInvoices',
            'recentBasts',
            'recentActivities'
        ));
    }
}
