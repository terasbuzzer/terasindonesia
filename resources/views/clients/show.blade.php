@extends('layouts.admin')

@section('page_title', $client->company_name)

@section('header_actions')
    @if (auth()->user()->hasRole(['super_admin', 'admin']))
        <a href="{{ route('clients.edit', $client) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold border border-slate-700">Edit Klien</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3 text-sm">
                <div class="text-xs font-bold uppercase tracking-wider text-cyan-400">Profil Klien</div>
                <div><span class="text-slate-400 block text-xs">Perusahaan</span><span class="font-bold text-white">{{ $client->company_name }}</span></div>
                <div><span class="text-slate-400 block text-xs">PIC</span><span>{{ $client->pic_name }}</span></div>
                <div><span class="text-slate-400 block text-xs">Telepon / WA</span><span>{{ $client->phone }}</span></div>
                <div><span class="text-slate-400 block text-xs">Email</span><span>{{ $client->email ?: '-' }}</span></div>
                <div><span class="text-slate-400 block text-xs">Alamat</span><span>{{ $client->address ?: '-' }}</span></div>
                <div><span class="text-slate-400 block text-xs">Catatan</span><span>{{ $client->notes ?: '-' }}</span></div>
            </div>

            <div class="bg-slate-900 border border-emerald-500/30 rounded-2xl p-6 space-y-3 text-sm">
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-400">Kode Akses Portal Klien</div>
                <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-lg font-extrabold text-emerald-300 text-center">
                    {{ $client->access_code }}
                </div>
                <div class="text-xs text-slate-400 break-all">
                    Link Unik: <a href="{{ route('client-access.link', $client->access_code) }}" target="_blank" class="text-cyan-400 hover:underline">{{ route('client-access.link', $client->access_code) }}</a>
                </div>
                @if (auth()->user()->hasRole(['super_admin', 'admin']))
                    <form method="POST" action="{{ route('clients.regenerate-code', $client) }}" onsubmit="return confirm('Regenerate kode akses klien? Kode lama akan langsung dinonaktifkan.')">
                        @csrf
                        <button type="submit" class="w-full py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/30 font-bold text-xs">
                            Regenerate Kode Akses
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="font-bold text-white text-sm mb-4">Proyek Terkait ({{ $client->projects->count() }})</h3>
                <div class="space-y-2 text-sm">
                    @forelse ($client->projects as $project)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <a href="{{ route('projects.show', $project) }}" class="font-semibold text-cyan-300 hover:underline">{{ $project->code }} — {{ $project->name }}</a>
                                <div class="text-xs text-slate-400">Status: {{ $project->statusLabel() }}</div>
                            </div>
                            <div class="text-xs font-bold">Rp{{ number_format($project->budget, 0, ',', '.') }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada proyek.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h3 class="font-bold text-white text-sm mb-4">Riwayat Invoice ({{ $client->invoices->count() }})</h3>
                <div class="space-y-2 text-sm">
                    @forelse ($client->invoices as $inv)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <a href="{{ route('invoices.show', $inv) }}" class="font-semibold text-cyan-300 hover:underline">{{ $inv->invoice_number }}</a>
                                <div class="text-xs text-slate-400">{{ $inv->issue_date->format('d M Y') }} · {{ $inv->statusLabel() }}</div>
                            </div>
                            <div class="text-xs font-bold">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada invoice.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
