@extends('layouts.admin')

@section('page_title', 'Arsip & Pencarian Dokumen')

@section('content')
    <form method="GET" class="bg-slate-900 border border-slate-800 rounded-2xl p-5 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Nomor dokumen, klien, atau proyek..."
            class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">

        <select name="type" class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">
            <option value="all" @selected($type === 'all')>Semua Dokumen (Invoice &amp; BAST)</option>
            <option value="invoice" @selected($type === 'invoice')>Hanya Invoice</option>
            <option value="bast" @selected($type === 'bast')>Hanya BAST</option>
        </select>

        @if (! auth()->user()->isClient())
            <select name="client_id" class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">
                <option value="">Semua Klien</option>
                @foreach ($clients as $c)
                    <option value="{{ $c->id }}" @selected($clientId == $c->id)>{{ $c->company_name }}</option>
                @endforeach
            </select>
        @endif

        <select name="project_id" class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">
            <option value="">Semua Proyek</option>
            @foreach ($projects as $p)
                <option value="{{ $p->id }}" @selected($projectId == $p->id)>{{ $p->code }} — {{ $p->name }}</option>
            @endforeach
        </select>

        <input type="text" name="status" value="{{ $status }}" placeholder="Status (mis: paid, signed, draft)"
            class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">
        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">
        <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-xl bg-slate-950 border border-slate-800 px-3.5 py-2.5 text-sm text-white">

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-cyan-400 text-slate-950 font-bold text-sm">Cari Arsip</button>
            <a href="{{ route('archive.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-sm font-semibold">Reset</a>
        </div>
    </form>

    <div class="space-y-6">
        @if ($type === 'all' || $type === 'invoice')
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800 font-bold text-sm text-cyan-400">Arsip Invoice ({{ $invoices->count() }})</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-5 py-3">Nomor Invoice</th>
                                <th class="px-5 py-3">Klien</th>
                                <th class="px-5 py-3">Proyek</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Unduh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($invoices as $inv)
                                <tr class="hover:bg-slate-800/40">
                                    <td class="px-5 py-3 font-bold text-cyan-300"><a href="{{ route('invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                    <td class="px-5 py-3">{{ $inv->client->company_name }}</td>
                                    <td class="px-5 py-3 text-slate-400">{{ $inv->project?->name ?? '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-slate-400">{{ $inv->issue_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3 font-semibold">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-xs">{{ $inv->statusLabel() }}</td>
                                    <td class="px-5 py-3 text-right"><a href="{{ route('invoices.pdf', $inv) }}" class="text-xs font-bold text-emerald-400 hover:underline">PDF</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-6 text-center text-slate-500">Tidak ada arsip invoice yang sesuai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if ($type === 'all' || $type === 'bast')
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800 font-bold text-sm text-emerald-400">Arsip BAST ({{ $basts->count() }})</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-5 py-3">Nomor BAST</th>
                                <th class="px-5 py-3">Klien</th>
                                <th class="px-5 py-3">Proyek</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Kondisi</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Unduh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($basts as $bast)
                                <tr class="hover:bg-slate-800/40">
                                    <td class="px-5 py-3 font-bold text-emerald-300"><a href="{{ route('basts.show', $bast) }}">{{ $bast->bast_number }}</a></td>
                                    <td class="px-5 py-3">{{ $bast->client->company_name }}</td>
                                    <td class="px-5 py-3 text-slate-400">{{ $bast->project?->name ?? '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-slate-400">{{ $bast->handover_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3 text-xs">{{ $bast->conditionLabel() }}</td>
                                    <td class="px-5 py-3 text-xs">{{ $bast->statusLabel() }}</td>
                                    <td class="px-5 py-3 text-right"><a href="{{ route('basts.pdf', $bast) }}" class="text-xs font-bold text-emerald-400 hover:underline">PDF</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-6 text-center text-slate-500">Tidak ada arsip BAST yang sesuai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
