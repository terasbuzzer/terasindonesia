@extends('layouts.admin')

@section('page_title', $user->exists ? 'Edit Pengguna Internal' : 'Tambah Pengguna Internal')

@section('content')
    <div class="max-w-xl bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="space-y-4">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Username *</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Sandi {{ $user->exists ? '(Kosongkan jika tetap)' : '*' }}</label>
                    <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Role Internal *</label>
                    <select name="role" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin / Staff</option>
                        <option value="finance" @selected(old('role', $user->role) === 'finance')>Finance</option>
                    </select>
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded bg-slate-950 border-slate-700">
                Akun Aktif
            </label>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-400 text-slate-950 font-bold text-sm">Simpan</button>
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
