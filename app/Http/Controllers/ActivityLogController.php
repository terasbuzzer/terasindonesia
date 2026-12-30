<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $module = (string) $request->query('module', '');
        $search = trim((string) $request->query('q', ''));

        $logs = ActivityLog::with('user')
            ->when($module !== '', fn ($q) => $q->where('module', $module))
            ->when($search !== '', fn ($q) => $q->where('description', 'like', "%{$search}%"))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');

        return view('activity_logs.index', compact('logs', 'modules', 'module', 'search'));
    }
}
