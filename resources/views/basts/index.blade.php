@extends('layouts.admin')

@section('page_title', 'Berita Acara Serah Terima (BAST)')

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <span class="px-3.5 py-2 rounded-xl bg-zinc-100 text-zinc-700 font-semibold text-xs border border-zinc-200">Otomatis dari Invoice Lunas</span>
    @endif
@endsection

@section('content')
    <form method="GET" class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="No. BAST / Klien / Proyek..."
            class="lg:col-span-2 rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">

        <select name="status" class="rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Bast::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>

        @if (! auth()->user()->isClient())
            <select name="client_id" class="rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white">
                <option value="">Semua Klien</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected($clientId == $client->id)>{{ $client->company_name }}</option>
                @endforeach
            </select>
        @endif

        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white">
        <div class="flex gap-2">
            <input type="date" name="date_to" value="{{ $dateTo }}" class="flex-1 rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">Filter</button>
        </div>
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">No. BAST</th>
                        <th class="px-5 py-3.5">Klien &amp; Proyek</th>
                        <th class="px-5 py-3.5">Tanggal Serah Terima</th>
                        <th class="px-5 py-3.5">Kondisi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($basts as $bast)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3.5 font-bold text-emerald-300">
                                <a href="{{ route('basts.show', $bast) }}">{{ $bast->bast_number }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-white">{{ $bast->client->company_name }}</div>
                                <div class="text-xs text-slate-400">{{ $bast->project?->name ?? 'Tanpa proyek' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $bast->handover_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $bast->conditionLabel() }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-200">{{ $bast->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('basts.show', $bast) }}" class="text-xs text-cyan-400 hover:underline">Detail</a>
                                <a href="{{ route('basts.pdf', $bast) }}" class="text-xs text-emerald-400 hover:underline">PDF</a>
                                @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                                    <a href="{{ route('basts.edit', $bast) }}" class="text-xs text-amber-400 hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada dokumen BAST.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($basts->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $basts->links() }}</div>
        @endif
    </div>
@endsection
