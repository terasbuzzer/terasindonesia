<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $clients = Client::withCount(['projects', 'invoices', 'basts'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('company_name', 'like', "%{$search}%")
                        ->orWhere('pic_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('clients.index', compact('clients', 'search'));
    }

    public function create(): View
    {
        return view('clients.form', ['client' => new Client()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'pic_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $client = Client::create($data);
        ActivityLogger::log('create', 'Klien', "Menambahkan klien {$client->company_name} (PIC: {$client->pic_name}).");

        return redirect()->route('clients.index')->with('success', 'Data klien berhasil ditambahkan.');
    }

    public function show(Client $client): View
    {
        $client->load(['projects' => fn ($q) => $q->latest(), 'invoices' => fn ($q) => $q->latest(), 'basts' => fn ($q) => $q->latest()]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.form', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'pic_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $client->update($data);
        ActivityLogger::log('update', 'Klien', "Memperbarui data klien {$client->company_name}.");

        return redirect()->route('clients.show', $client)->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $name = $client->company_name;
        $client->delete();
        ActivityLogger::log('delete', 'Klien', "Menghapus klien {$name}.");

        return redirect()->route('clients.index')->with('success', 'Data klien berhasil dihapus.');
    }

    public function regenerateCode(Client $client): RedirectResponse
    {
        $newCode = $client->regenerateAccessCode();
        ActivityLogger::log('regenerate_code', 'Klien', "Memperbarui kode akses klien {$client->company_name} menjadi {$newCode}.");

        return back()->with('success', "Kode akses baru berhasil dibuat: {$newCode}");
    }
}
