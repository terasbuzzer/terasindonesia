@extends('layouts.admin')

@section('page_title', $project->code . ' — ' . $project->name)

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <a href="{{ route('invoices.create', ['project_id' => $project->id]) }}" class="px-3.5 py-2 rounded-xl bg-cyan-400 text-slate-950 font-bold text-xs">+ Buat Invoice</a>
        <a href="{{ route('basts.create', ['project_id' => $project->id]) }}" class="px-3.5 py-2 rounded-xl bg-emerald-400 text-slate-950 font-bold text-xs">+ Generate BAST Otomatis</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3 text-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-cyan-400">Detail Proyek</div>
            <div><span class="text-slate-400 block text-xs">Kode</span><span class="font-bold">{{ $project->code }}</span></div>
            <div><span class="text-slate-400 block text-xs">Klien</span><span class="font-semibold">{{ $project->client->company_name }}</span></div>
            <div><span class="text-slate-400 block text-xs">Status</span><span>{{ $project->statusLabel() }}</span></div>
            <div><span class="text-slate-400 block text-xs">Budget</span><span class="font-bold text-cyan-300">Rp{{ number_format($project->budget, 0, ',', '.') }}</span></div>
            <div><span class="text-slate-400 block text-xs">Periode</span><span>{{ $project->start_date?->format('d M Y') ?? '-' }} s/d {{ $project->end_date?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-slate-400 block text-xs">Deskripsi</span><p class="text-slate-300 mt-1">{{ $project->description ?: '-' }}</p></div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="font-bold text-white text-sm mb-4">Invoice Proyek ({{ $project->invoices->count() }})</h3>
                <div class="space-y-2 text-sm">
                    @forelse ($project->invoices as $inv)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <a href="{{ route('invoices.show', $inv) }}" class="font-semibold text-cyan-300 hover:underline">{{ $inv->invoice_number }}</a>
                                <div class="text-xs text-slate-400">{{ $inv->statusLabel() }} · Terbit {{ $inv->issue_date->format('d M Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</div>
                                <a href="{{ route('invoices.pdf', $inv) }}" class="text-xs text-emerald-400 hover:underline">PDF</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada invoice untuk proyek ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="font-bold text-white text-sm mb-4">BAST Proyek ({{ $project->basts->count() }})</h3>
                <div class="space-y-2 text-sm">
                    @forelse ($project->basts as $bast)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <a href="{{ route('basts.show', $bast) }}" class="font-semibold text-emerald-300 hover:underline">{{ $bast->bast_number }}</a>
                                <div class="text-xs text-slate-400">{{ $bast->statusLabel() }} · {{ $bast->handover_date->format('d M Y') }}</div>
                            </div>
                            <a href="{{ route('basts.pdf', $bast) }}" class="text-xs text-emerald-400 hover:underline">PDF</a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada BAST untuk proyek ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
