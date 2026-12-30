@extends('layouts.admin')

@section('page_title', 'Log Aktivitas Pengguna')

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari deskripsi aktivitas..."
            class="flex-1 min-w-[220px] rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white">
        <select name="module" class="rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white">
            <option value="">Semua Modul</option>
            @foreach ($modules as $mod)
                <option value="{{ $mod }}" @selected($module === $mod)>{{ $mod }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Modul / Aksi</th>
                        <th class="px-5 py-3">Deskripsi</th>
                        <th class="px-5 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3 text-xs text-slate-400 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                            <td class="px-5 py-3 font-semibold text-white">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-5 py-3 text-xs text-cyan-300">{{ $log->module }} · {{ $log->action }}</td>
                            <td class="px-5 py-3 text-slate-300">{{ $log->description }}</td>
                            <td class="px-5 py-3 text-xs text-slate-500">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada log aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
