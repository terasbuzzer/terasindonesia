<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Services\ActivityLogger;
use App\Services\DocumentNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $projects = Project::with('client')
            ->withCount(['invoices', 'basts'])
            ->when($user->isClient(), fn ($q) => $q->where('client_id', $user->client_id ?? 0))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('projects.index', compact('projects', 'search', 'status'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('company_name')->get();
        $defaultCode = DocumentNumberService::nextProjectCode();

        return view('projects.form', [
            'project' => new Project(['code' => $defaultCode, 'status' => 'active']),
            'clients' => $clients,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'code' => ['required', 'string', 'max:50', 'unique:projects,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:planning,active,completed,cancelled'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
        ]);

        $data['budget'] = $data['budget'] ?? 0;
        $project = Project::create($data);
        ActivityLogger::log('create', 'Proyek', "Membuat proyek {$project->code} - {$project->name}.");

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project): View
    {
        $user = Auth::user();
        if ($user->isClient() && $project->client_id !== $user->client_id) {
            abort(403);
        }

        $project->load(['client', 'invoices.items', 'basts.items']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $clients = Client::orderBy('company_name')->get();

        return view('projects.form', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'code' => ['required', 'string', 'max:50', 'unique:projects,code,' . $project->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:planning,active,completed,cancelled'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
        ]);

        $data['budget'] = $data['budget'] ?? 0;
        $project->update($data);
        ActivityLogger::log('update', 'Proyek', "Memperbarui proyek {$project->code} - {$project->name}.");

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $label = "{$project->code} - {$project->name}";
        $project->delete();
        ActivityLogger::log('delete', 'Proyek', "Menghapus proyek {$label}.");

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }
}
