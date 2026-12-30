@extends('layouts.admin')

@section('page_title', 'Daftar Invoice')

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <a href="{{ route('invoices.create') }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs">+ Buat Invoice</a>
    @endif
@endsection

@section('content')
    <form method="GET" class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="No. Invoice / Klien / Proyek..."
            class="lg:col-span-2 rounded-xl bg-slate-900 border border-slate-800 px-4 py-2.5 text-sm text-white focus:border-cyan-400 focus:outline-none">

        <select name="status" class="rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Invoice::STATUSES as $key => $label)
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

        <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white" title="Dari tanggal">
        <div class="flex gap-2">
            <input type="date" name="date_to" value="{{ $dateTo }}" class="flex-1 rounded-xl bg-slate-900 border border-slate-800 px-3 py-2.5 text-sm text-white" title="Sampai tanggal">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">Filter</button>
        </div>
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">No. Invoice</th>
                        <th class="px-5 py-3.5">Klien &amp; Proyek</th>
                        <th class="px-5 py-3.5">Terbit / Jatuh Tempo</th>
                        <th class="px-5 py-3.5">Total / Terbayar</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($invoices as $inv)
                        @php
                            $badge = match ($inv->status) {
                                'paid' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                                'partial' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
                                'overdue' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                                'cancelled' => 'bg-slate-800 text-slate-400 border-slate-700',
                                default => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                            };
                        @endphp
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-5 py-3.5 font-bold text-cyan-300">
                                <a href="{{ route('invoices.show', $inv) }}">{{ $inv->invoice_number }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-white">{{ $inv->client->company_name }}</div>
                                <div class="text-xs text-slate-400">{{ $inv->project?->name ?? 'Tanpa proyek' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                <div>{{ $inv->issue_date->format('d M Y') }}</div>
                                <div class="text-slate-500">Jatuh tempo: {{ $inv->due_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-white">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</div>
                                <div class="text-xs text-emerald-400">Terbayar: Rp{{ number_format($inv->paid_amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badge }}">{{ $inv->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('invoices.show', $inv) }}" class="text-xs text-cyan-400 hover:underline">Detail</a>
                                <a href="{{ route('invoices.pdf', $inv) }}" class="text-xs text-emerald-400 hover:underline">PDF</a>
                                @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                                    <a href="{{ route('invoices.edit', $inv) }}" class="text-xs text-amber-400 hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Tidak ada data invoice ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $invoices->links() }}</div>
        @endif
    </div>
@endsection
