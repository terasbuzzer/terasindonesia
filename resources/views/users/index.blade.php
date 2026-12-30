@extends('layouts.admin')

@section('page_title', 'Manajemen Pengguna & Role')

@section('header_actions')
    <a href="{{ route('users.create') }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 text-slate-950 font-bold text-xs">+ Tambah User</a>
@endsection

@section('content')
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Klien Terkait</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach ($users as $u)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3.5 font-bold text-white">{{ $u->name }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $u->email }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-500/15 text-cyan-300">{{ $u->roleLabel() }}</span></td>
                            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $u->client?->company_name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('users.edit', $u) }}" class="text-xs text-amber-400 hover:underline">Edit</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
