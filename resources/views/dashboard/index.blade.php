@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <a href="{{ route('invoices.create') }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs">+ Buat Invoice</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Invoice</div>
            <div class="text-3xl font-extrabold text-white mt-2">{{ $totalInvoices }}</div>
            <div class="text-xs text-slate-400 mt-1">
                <span class="text-emerald-400 font-semibold">{{ $paidInvoices }} Lunas</span> ·
                <span class="text-amber-400 font-semibold">{{ $unpaidInvoices }} Belum Lunas</span>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Transaksi</div>
            <div class="text-2xl font-extrabold text-cyan-400 mt-2">Rp{{ number_format($totalTransactionAmount, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">
                Masuk: <span class="text-emerald-400 font-semibold">Rp{{ number_format($totalPaidAmount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Piutang / Belum Dibayar</div>
            <div class="text-2xl font-extrabold text-amber-400 mt-2">Rp{{ number_format($totalOutstandingAmount, 0, ',', '.') }}</div>
            <div class="text-xs text-rose-400 mt-1 font-medium">{{ $overdueInvoices }} invoice jatuh tempo</div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Dokumen BAST</div>
            <div class="text-3xl font-extrabold text-white mt-2">{{ $totalBasts }}</div>
            <div class="text-xs text-slate-400 mt-1">
                <span class="text-emerald-400 font-semibold">{{ $signedBasts }} Ditandatangani</span> · {{ $totalProjects }} Proyek
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <!-- Recent Invoices -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                    <h2 class="font-bold text-white text-sm">Invoice Terbaru</h2>
                    <a href="{{ route('invoices.index') }}" class="text-xs text-cyan-400 hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-5 py-3">Nomor</th>
                                <th class="px-5 py-3">Klien</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($recentInvoices as $inv)
                                <tr class="hover:bg-slate-800/40">
                                    <td class="px-5 py-3 font-semibold text-cyan-300">
                                        <a href="{{ route('invoices.show', $inv) }}">{{ $inv->invoice_number }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-slate-300">{{ $inv->client->company_name }}</td>
                                    <td class="px-5 py-3 font-semibold">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-200">{{ $inv->statusLabel() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada data invoice.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent BAST -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                    <h2 class="font-bold text-white text-sm">BAST Terbaru</h2>
                    <a href="{{ route('basts.index') }}" class="text-xs text-cyan-400 hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-5 py-3">Nomor BAST</th>
                                <th class="px-5 py-3">Klien</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($recentBasts as $bast)
                                <tr class="hover:bg-slate-800/40">
                                    <td class="px-5 py-3 font-semibold text-emerald-300">
                                        <a href="{{ route('basts.show', $bast) }}">{{ $bast->bast_number }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-slate-300">{{ $bast->client->company_name }}</td>
                                    <td class="px-5 py-3 text-slate-400">{{ $bast->handover_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-200">{{ $bast->statusLabel() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada data BAST.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Activity Feed -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                <h2 class="font-bold text-white text-sm">Aktivitas Terbaru</h2>
                @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                    <a href="{{ route('activity-logs.index') }}" class="text-xs text-cyan-400 hover:underline">Log Lengkap</a>
                @endif
            </div>
            <div class="p-5 space-y-4">
                @forelse ($recentActivities as $log)
                    <div class="border-l-2 border-cyan-500/40 pl-3.5">
                        <div class="text-xs font-semibold text-cyan-300">{{ $log->module }} · {{ $log->user?->name ?? 'System' }}</div>
                        <div class="text-xs text-slate-300 mt-0.5">{{ $log->description }}</div>
                        <div class="text-[11px] text-slate-500 mt-1">{{ $log->created_at?->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="text-xs text-slate-500">Belum ada aktivitas tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
