@extends('layouts.admin')

@section('page_title', $bast->bast_number)

@section('header_actions')
    <a href="{{ route('basts.pdf', $bast) }}" class="px-3.5 py-2 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-xs">Unduh PDF</a>
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <a href="{{ route('basts.edit', $bast) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold border border-slate-700">Edit</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-800 pb-5">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-400">Berita Acara Serah Terima</div>
                        <h2 class="text-2xl font-extrabold text-white mt-1">{{ $bast->bast_number }}</h2>
                        <div class="text-xs text-slate-400 mt-1">
                            Tanggal Serah Terima: {{ $bast->handover_date->format('d M Y') }} · Kondisi: {{ $bast->conditionLabel() }}
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                        {{ $bast->statusLabel() }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="text-xs text-cyan-400 font-bold mb-1">PIHAK PERTAMA (Penyerah)</div>
                        <div class="font-bold text-white">{{ $bast->first_party_name }}</div>
                        <div class="text-xs text-slate-400">{{ $bast->first_party_position }} — {{ $bast->first_party_company }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="text-xs text-emerald-400 font-bold mb-1">PIHAK KEDUA (Penerima)</div>
                        <div class="font-bold text-white">{{ $bast->second_party_name }}</div>
                        <div class="text-xs text-slate-400">{{ $bast->second_party_position }} — {{ $bast->second_party_company }}</div>
                    </div>
                </div>

                @if ($bast->summary)
                    <div class="text-sm text-slate-300 bg-slate-950 border border-slate-800 rounded-xl p-4">
                        {{ $bast->summary }}
                    </div>
                @endif

                <div class="overflow-x-auto border border-slate-800 rounded-xl">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-4 py-3">Pekerjaan / Barang</th>
                                <th class="px-4 py-3">Spesifikasi</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach ($bast->items as $item)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-white">{{ $item->item_name }}</td>
                                    <td class="px-4 py-3 text-slate-400 text-xs">{{ $item->specification ?: '-' }}</td>
                                    <td class="px-4 py-3 text-slate-300">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                                    <td class="px-4 py-3 text-emerald-300 text-xs font-semibold">{{ $item->condition }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($bast->notes)
                    <div class="text-xs text-slate-400">Catatan: {{ $bast->notes }}</div>
                @endif
            </div>

            <!-- Dual Digital Signatures -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pihak Pertama -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-cyan-400 text-sm">Tanda Tangan Pihak Pertama</h3>
                    @if ($bast->first_party_signature)
                        <div class="bg-white rounded-xl p-3 text-center">
                            <img src="{{ $bast->first_party_signature }}" alt="TTD Pihak Pertama" class="max-h-24 mx-auto">
                        </div>
                    @endif
                    @if (! auth()->user()->isClient())
                        <form method="POST" action="{{ route('basts.signature', $bast) }}" onsubmit="return prepareBastSig('first')" class="space-y-2">
                            @csrf
                            <input type="hidden" name="party" value="first">
                            <canvas id="canvasFirst" width="300" height="120" class="w-full bg-white rounded-xl border border-slate-700 touch-none cursor-crosshair"></canvas>
                            <input type="hidden" name="signature_data" id="sigFirst">
                            <div class="flex gap-2">
                                <button type="button" onclick="clearCanvas('first')" class="px-3 py-1.5 rounded-lg bg-slate-800 text-xs">Bersihkan</button>
                                <button type="submit" class="flex-1 px-3 py-1.5 rounded-lg bg-cyan-400 text-slate-950 font-bold text-xs">Simpan TTD Pihak 1</button>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Pihak Kedua -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-emerald-400 text-sm">Tanda Tangan Pihak Kedua</h3>
                    @if ($bast->second_party_signature)
                        <div class="bg-white rounded-xl p-3 text-center">
                            <img src="{{ $bast->second_party_signature }}" alt="TTD Pihak Kedua" class="max-h-24 mx-auto">
                        </div>
                    @endif
                    <form method="POST" action="{{ route('basts.signature', $bast) }}" onsubmit="return prepareBastSig('second')" class="space-y-2">
                        @csrf
                        <input type="hidden" name="party" value="second">
                        <canvas id="canvasSecond" width="300" height="120" class="w-full bg-white rounded-xl border border-slate-700 touch-none cursor-crosshair"></canvas>
                        <input type="hidden" name="signature_data" id="sigSecond">
                        <div class="flex gap-2">
                            <button type="button" onclick="clearCanvas('second')" class="px-3 py-1.5 rounded-lg bg-slate-800 text-xs">Bersihkan</button>
                            <button type="submit" class="flex-1 px-3 py-1.5 rounded-lg bg-emerald-400 text-slate-950 font-bold text-xs">Simpan TTD Pihak 2</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-white text-sm">Dokumen Pendukung</h3>
                <div class="space-y-2 text-xs">
                    @forelse ($bast->attachments as $att)
                        <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                            <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-cyan-300 hover:underline truncate">{{ $att->original_name }}</a>
                            @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                                <form method="POST" action="{{ route('basts.attachments.destroy', [$bast, $att]) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada lampiran.</p>
                    @endforelse
                </div>
                @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                    <form method="POST" action="{{ route('basts.attachments.store', $bast) }}" enctype="multipart/form-data" class="space-y-2 pt-2 border-t border-slate-800">
                        @csrf
                        <input type="file" name="attachment" required class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white">
                        <button type="submit" class="w-full py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">Unggah Dokumen</button>
                    </form>
                @endif
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                <h3 class="font-bold text-white text-sm">Riwayat Perubahan</h3>
                <div class="space-y-3 text-xs">
                    @forelse ($bast->revisions as $rev)
                        <div class="border-l-2 border-slate-700 pl-3">
                            <div class="font-semibold text-slate-200">{{ $rev->summary }}</div>
                            <div class="text-slate-500 mt-0.5">{{ $rev->user?->name ?? 'System' }} · {{ $rev->created_at?->format('d M Y H:i') }}</div>
                        </div>
                    @empty
                        <p class="text-slate-500">Belum ada riwayat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const pads = {};

    function initPad(key, canvasId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        pads[key] = { canvas, ctx, drawing: false, hasStroke: false };

        const getPos = (e) => {
            const rect = canvas.getBoundingClientRect();
            const cx = e.touches ? e.touches[0].clientX : e.clientX;
            const cy = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (cx - rect.left) * (canvas.width / rect.width),
                y: (cy - rect.top) * (canvas.height / rect.height)
            };
        };

        ['mousedown', 'touchstart'].forEach(ev => canvas.addEventListener(ev, e => {
            pads[key].drawing = true;
            const p = getPos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            e.preventDefault();
        }));

        ['mousemove', 'touchmove'].forEach(ev => canvas.addEventListener(ev, e => {
            if (!pads[key].drawing) return;
            const p = getPos(e);
            ctx.lineWidth = 2.5;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#0f172a';
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            pads[key].hasStroke = true;
            e.preventDefault();
        }));

        ['mouseup', 'mouseleave', 'touchend'].forEach(ev => canvas.addEventListener(ev, () => {
            pads[key].drawing = false;
        }));
    }

    initPad('first', 'canvasFirst');
    initPad('second', 'canvasSecond');

    function clearCanvas(key) {
        const pad = pads[key];
        if (!pad) return;
        pad.ctx.clearRect(0, 0, pad.canvas.width, pad.canvas.height);
        pad.hasStroke = false;
    }

    function prepareBastSig(key) {
        const pad = pads[key];
        if (!pad || !pad.hasStroke) {
            alert('Silakan bubuhkan tanda tangan pada kotak terlebih dahulu.');
            return false;
        }
        document.getElementById(key === 'first' ? 'sigFirst' : 'sigSecond').value = pad.canvas.toDataURL('image/png');
        return true;
    }
</script>
@endpush
