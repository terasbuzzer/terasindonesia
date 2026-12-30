@extends('layouts.admin')

@section('page_title', 'Manajemen Proyek')

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin']))
        <a href="{{ route('projects.create') }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs">+ Tambah Proyek</a>
    @endif
@endsection

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode, nama proyek, atau klien..."
            class="flex-1 min-w-[220px] rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">
        <select name="status" class="rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white">
            <option value="">Semua Status</option>
            <option value="planning" @selected($status === 'planning')>Perencanaan</option>
            <option value="active" @selected($status === 'active')>Berjalan</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
            <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Kode &amp; Nama Proyek</th>
                        <th class="px-5 py-3.5">Klien</th>
                        <th class="px-5 py-3.5">Periode</th>
                        <th class="px-5 py-3.5">Budget</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($projects as $project)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('projects.show', $project) }}" class="font-bold text-cyan-300 hover:underline">{{ $project->code }}</a>
                                <div class="text-white font-medium">{{ $project->name }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $project->client->company_name }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-400">
                                {{ $project->start_date?->format('d M Y') ?? '-' }} s/d {{ $project->end_date?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 font-semibold">Rp{{ number_format($project->budget, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-200">{{ $project->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('projects.show', $project) }}" class="text-xs text-cyan-400 hover:underline">Detail</a>
                                @if (auth()->user()->hasRole(['super_admin', 'admin']))
                                    <a href="{{ route('projects.edit', $project) }}" class="text-xs text-amber-400 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Hapus proyek ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada proyek.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($projects->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $projects->links() }}</div>
        @endif
    </div>
@endsection
