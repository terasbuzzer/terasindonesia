@extends('layouts.admin')

@section('page_title', 'Data Klien')

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin']))
        <a href="{{ route('clients.create') }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs">+ Tambah Klien</a>
    @endif
@endsection

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari perusahaan, PIC, email, atau telepon..."
            class="flex-1 min-w-[240px] rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">Cari</button>
        @if ($search)
            <a href="{{ route('clients.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-slate-400">Reset</a>
        @endif
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Perusahaan</th>
                        <th class="px-5 py-3.5">PIC &amp; Kontak</th>
                        <th class="px-5 py-3.5">Kode Akses Klien</th>
                        <th class="px-5 py-3.5">Proyek / Dokumen</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($clients as $client)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('clients.show', $client) }}" class="font-bold text-white hover:text-cyan-300">{{ $client->company_name }}</a>
                                <div class="text-xs text-slate-500 truncate max-w-xs">{{ $client->address ?: '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                <div class="font-semibold text-white">{{ $client->pic_name }}</div>
                                <div>{{ $client->phone }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 font-mono text-xs text-emerald-300">
                                    {{ $client->access_code }}
                                </div>
                                <div class="mt-1 flex items-center gap-2 text-[11px]">
                                    <a href="{{ route('client-access.link', $client->access_code) }}" target="_blank" class="text-cyan-400 hover:underline">Link Akses</a>
                                    @if (auth()->user()->hasRole(['super_admin', 'admin']))
                                        <form method="POST" action="{{ route('clients.regenerate-code', $client) }}" class="inline" onsubmit="return confirm('Regenerate kode akses klien? Kode lama tidak akan berlaku lagi.')">
                                            @csrf
                                            <button type="submit" class="text-amber-400 hover:underline">Regenerate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                {{ $client->projects_count }} Proyek · {{ $client->invoices_count }} Invoice · {{ $client->basts_count }} BAST
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('clients.show', $client) }}" class="text-xs text-cyan-400 hover:underline">Detail</a>
                                @if (auth()->user()->hasRole(['super_admin', 'admin']))
                                    <a href="{{ route('clients.edit', $client) }}" class="text-xs text-amber-400 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Hapus klien ini beserta data terkait?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data klien.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($clients->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection
