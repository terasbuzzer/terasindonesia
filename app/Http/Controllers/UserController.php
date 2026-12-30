<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('client')->latest()->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('company_name')->get();

        return view('users.form', ['user' => new User(['is_active' => true, 'role' => 'admin']), 'clients' => $clients]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:super_admin,admin,finance'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('create', 'Pengguna', "Menambahkan akun internal {$user->username} dengan role {$user->roleLabel()}.");

        return redirect()->route('users.index')->with('success', 'Pengguna internal berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $clients = Client::orderBy('company_name')->get();

        return view('users.form', compact('user', 'clients'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:super_admin,admin,finance'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        ActivityLogger::log('update', 'Pengguna', "Memperbarui akun {$user->username} ({$user->roleLabel()}).");

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $email = $user->email;
        $user->delete();
        ActivityLogger::log('delete', 'Pengguna', "Menghapus akun {$email}.");

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
