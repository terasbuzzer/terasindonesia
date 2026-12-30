@extends('layouts.admin')

@section('page_title', $invoice->invoice_number)

@section('header_actions')
    <a href="{{ route('invoices.pdf', $invoice) }}" class="px-3.5 py-2 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-xs">Unduh PDF</a>
    @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
        <a href="{{ route('invoices.edit', $invoice) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold border border-slate-700">Edit</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Invoice Detail -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-800 pb-5">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-cyan-400">Invoice Resmi</div>
                        <h2 class="text-2xl font-extrabold text-white mt-1">{{ $invoice->invoice_number }}</h2>
                        <div class="text-xs text-slate-400 mt-1">
                            Terbit: {{ $invoice->issue_date->format('d M Y') }} · Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">
                            {{ $invoice->statusLabel() }}
                        </span>
                        @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                            <form method="POST" action="{{ route('invoices.status', $invoice) }}" class="mt-2 flex items-center gap-2 justify-end">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg bg-slate-950 border border-slate-800 px-2.5 py-1 text-xs text-white">
                                    @foreach (\App\Models\Invoice::STATUSES as $k => $lbl)
                                        <option value="{{ $k }}" @selected($invoice->status === $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 text-xs font-semibold hover:bg-slate-700">Ubah</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="text-xs text-slate-400 mb-1">Ditagihkan Kepada:</div>
                        <div class="font-bold text-white">{{ $invoice->client->company_name }}</div>
                        <div class="text-xs text-slate-300 mt-1">PIC: {{ $invoice->client->pic_name }} ({{ $invoice->client->phone }})</div>
                        <div class="text-xs text-slate-400 mt-1">{{ $invoice->client->address ?: '-' }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="text-xs text-slate-400 mb-1">Proyek Terkait:</div>
                        <div class="font-bold text-white">{{ $invoice->project ? $invoice->project->code . ' — ' . $invoice->project->name : 'Tidak terhubung proyek' }}</div>
                        @if ($invoice->notes)
                            <div class="text-xs text-slate-400 mt-2">Catatan: {{ $invoice->notes }}</div>
                        @endif
                    </div>
                </div>

                <!-- Items Table -->
                <div class="overflow-x-auto border border-slate-800 rounded-xl">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950 text-xs text-slate-400 uppercase">
                            <tr>
                                <th class="px-4 py-3">Deskripsi</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td class="px-4 py-3 text-white font-medium">{{ $item->description }}</td>
                                    <td class="px-4 py-3 text-slate-300">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                                    <td class="px-4 py-3 text-right text-slate-300">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-white">Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end">
                    <div class="w-full sm:w-80 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-400"><span>Subtotal</span><span>Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-slate-400"><span>Diskon</span><span>- Rp{{ number_format($invoice->discount_amount, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-slate-400"><span>Pajak ({{ $invoice->tax_rate }}%)</span><span>Rp{{ number_format($invoice->tax_amount, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between font-extrabold text-base text-white pt-2 border-t border-slate-800">
                            <span>Total</span><span class="text-cyan-400">Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-emerald-400 font-semibold"><span>Terbayar</span><span>Rp{{ number_format($invoice->paid_amount, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-amber-400 font-bold"><span>Sisa Tagihan</span><span>Rp{{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pembayaran -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-white text-sm">Riwayat Pembayaran</h3>
                <div class="space-y-2 text-sm">
                    @forelse ($invoice->payments as $pay)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950 border border-slate-800">
                            <div>
                                <div class="font-bold text-emerald-400">Rp{{ number_format($pay->amount, 0, ',', '.') }}</div>
                                <div class="text-xs text-slate-400">{{ $pay->payment_date->format('d M Y') }} · {{ $pay->payment_method }} {{ $pay->reference_number ? '· Ref: ' . $pay->reference_number : '' }}</div>
                            </div>
                            <div class="text-xs text-slate-500">Dicatat: {{ $pay->recorder?->name ?? '-' }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada pembayaran tercatat.</p>
                    @endforelse
                </div>

                @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']) && $invoice->remainingAmount() > 0)
                    <form method="POST" action="{{ route('invoices.payments.store', $invoice) }}" class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @csrf
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Nominal Pembayaran (Maks: Rp{{ number_format($invoice->remainingAmount(), 0, ',', '.') }})</label>
                            <input type="number" step="0.01" min="1" max="{{ $invoice->remainingAmount() }}" name="amount" value="{{ $invoice->remainingAmount() }}" required
                                class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Tanggal Bayar</label>
                            <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}" required
                                class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Metode Pembayaran</label>
                            <input type="text" name="payment_method" value="Transfer Bank BCA" required
                                class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">No. Referensi / Bukti</label>
                            <input type="text" name="reference_number" placeholder="Opsional"
                                class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-xs">Catat Pembayaran</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Sidebar: Signature, Attachments, Revisions -->
        <div class="space-y-6">
            <!-- Digital Signature -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-white text-sm">Tanda Tangan Elektronik</h3>
                @if ($invoice->signature_data)
                    <div class="p-3 rounded-xl bg-white text-slate-900 text-center">
                        <img src="{{ $invoice->signature_data }}" alt="Tanda Tangan" class="max-h-28 mx-auto">
                    </div>
                    <div class="text-xs text-slate-400">
                        Ditandatangani oleh <strong class="text-white">{{ $invoice->signed_by }}</strong><br>
                        {{ $invoice->signed_at?->format('d M Y H:i') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('invoices.signature', $invoice) }}" onsubmit="return prepareInvoiceSig()" class="space-y-3">
                    @csrf
                    <input type="text" name="signed_by" value="{{ auth()->user()->name }}" required placeholder="Nama Penanda Tangan"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-xs text-white">
                    <canvas id="invSigCanvas" width="320" height="140" class="w-full bg-white rounded-xl border border-slate-700 touch-none cursor-crosshair"></canvas>
                    <input type="hidden" name="signature_data" id="invSigData">
                    <div class="flex gap-2">
                        <button type="button" onclick="clearInvSig()" class="px-3 py-2 rounded-lg bg-slate-800 text-xs text-slate-300">Bersihkan</button>
                        <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-cyan-400 text-slate-950 font-bold text-xs">Simpan Tanda Tangan</button>
                    </div>
                </form>
            </div>

            <!-- Dokumen Pendukung -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-white text-sm">Dokumen Pendukung</h3>
                <div class="space-y-2 text-xs">
                    @forelse ($invoice->attachments as $att)
                        <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                            <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-cyan-300 hover:underline truncate">{{ $att->original_name }}</a>
                            @if (auth()->user()->hasRole(['super_admin', 'admin', 'finance']))
                                <form method="POST" action="{{ route('invoices.attachments.destroy', [$invoice, $att]) }}">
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
                    <form method="POST" action="{{ route('invoices.attachments.store', $invoice) }}" enctype="multipart/form-data" class="space-y-2 pt-2 border-t border-slate-800">
                        @csrf
                        <input type="file" name="attachment" required class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white">
                        <button type="submit" class="w-full py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold">Unggah Dokumen</button>
                    </form>
                @endif
            </div>

            <!-- Riwayat Perubahan -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                <h3 class="font-bold text-white text-sm">Riwayat Perubahan</h3>
                <div class="space-y-3 text-xs">
                    @forelse ($invoice->revisions as $rev)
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
    const invCanvas = document.getElementById('invSigCanvas');
    const invCtx = invCanvas.getContext('2d');
    let invDrawing = false;
    let invHasStroke = false;

    function getPos(canvas, e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    }

    ['mousedown', 'touchstart'].forEach(ev => invCanvas.addEventListener(ev, e => {
        invDrawing = true;
        const p = getPos(invCanvas, e);
        invCtx.beginPath();
        invCtx.moveTo(p.x, p.y);
        e.preventDefault();
    }));

    ['mousemove', 'touchmove'].forEach(ev => invCanvas.addEventListener(ev, e => {
        if (!invDrawing) return;
        const p = getPos(invCanvas, e);
        invCtx.lineWidth = 2.5;
        invCtx.lineCap = 'round';
        invCtx.strokeStyle = '#0f172a';
        invCtx.lineTo(p.x, p.y);
        invCtx.stroke();
        invHasStroke = true;
        e.preventDefault();
    }));

    ['mouseup', 'mouseleave', 'touchend'].forEach(ev => invCanvas.addEventListener(ev, () => {
        invDrawing = false;
    }));

    function clearInvSig() {
        invCtx.clearRect(0, 0, invCanvas.width, invCanvas.height);
        invHasStroke = false;
    }

    function prepareInvoiceSig() {
        if (!invHasStroke) {
            alert('Silakan bubuhkan tanda tangan pada kotak terlebih dahulu.');
            return false;
        }
        document.getElementById('invSigData').value = invCanvas.toDataURL('image/png');
        return true;
    }
</script>
@endpush
