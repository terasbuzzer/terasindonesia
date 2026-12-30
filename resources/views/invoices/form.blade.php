@extends('layouts.admin')

@section('page_title', $invoice->exists ? 'Edit Invoice ' . $invoice->invoice_number : 'Buat Invoice Baru')

@section('content')
    @php
        $existingItems = old('items', $invoice->exists
            ? $invoice->items->map(fn ($i) => [
                'description' => $i->description,
                'unit' => $i->unit,
                'quantity' => (float) $i->quantity,
                'unit_price' => (float) $i->unit_price,
            ])->toArray()
            : [['description' => '', 'unit' => 'Paket', 'quantity' => 1, 'unit_price' => 0]]
        );
    @endphp

    <form method="POST" action="{{ $invoice->exists ? route('invoices.update', $invoice) : route('invoices.store') }}" class="space-y-6">
        @csrf
        @if ($invoice->exists) @method('PUT') @endif

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h2 class="font-bold text-white text-sm">Informasi Umum Invoice</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor Invoice *</label>
                    <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}" required
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Klien *</label>
                    <select name="client_id" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Klien --</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $invoice->client_id) == $client->id)>{{ $client->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Proyek (Opsional)</label>
                    <select name="project_id" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Tanpa Proyek --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(old('project_id', $invoice->project_id) == $project->id)>
                                {{ $project->code }} — {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Terbit *</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}" required
                        style="color-scheme: dark;" onclick="this.showPicker && this.showPicker()"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white cursor-pointer focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Jatuh Tempo *</label>
                    <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}" required
                        style="color-scheme: dark;" onclick="this.showPicker && this.showPicker()"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white cursor-pointer focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Status *</label>
                    <select name="status" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        @foreach (\App\Models\Invoice::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $invoice->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-white text-sm">Rincian Item Barang / Jasa</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Ketik pada kolom deskripsi untuk memilih dari daftar layanan atau isi secara manual.</p>
                </div>
                <button type="button" onclick="addItemRow()" class="px-3 py-1.5 rounded-lg bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 text-xs font-bold">+ Tambah Item</button>
            </div>

            <div class="space-y-3" id="itemsContainer">
                @foreach ($existingItems as $idx => $item)
                    <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="sm:col-span-5 relative catalog-wrap">
                            <label class="block text-[11px] text-slate-400 mb-1">Deskripsi Jasa / Barang</label>
                            <input type="text" name="items[{{ $idx }}][description]" value="{{ $item['description'] ?? '' }}" required
                                autocomplete="off" placeholder="Ketik untuk cari layanan..."
                                onfocus="openCatalog(this)" oninput="filterCatalog(this)"
                                class="desc-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                            <div class="catalog-dropdown hidden absolute left-0 right-0 top-full mt-1 z-30 max-h-60 overflow-y-auto rounded-xl bg-slate-900 border border-slate-700 shadow-2xl divide-y divide-slate-800"></div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-slate-400 mb-1">Satuan</label>
                            <input type="text" name="items[{{ $idx }}][unit]" value="{{ $item['unit'] ?? 'Paket' }}" required
                                class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-slate-400 mb-1">Qty</label>
                            <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required oninput="recalcTotals()"
                                class="qty-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-slate-400 mb-1">Harga Satuan</label>
                            <input type="number" step="0.01" min="0" name="items[{{ $idx }}][unit_price]" value="{{ $item['unit_price'] ?? 0 }}" required oninput="recalcTotals()"
                                class="price-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-1 flex items-end justify-end">
                            <button type="button" onclick="removeItemRow(this)" class="px-2.5 py-2 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-bold">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-4 border-t border-slate-800">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">{{ old('notes', $invoice->notes) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Syarat &amp; Ketentuan Pembayaran</label>
                        <textarea name="terms" rows="2" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">{{ old('terms', $invoice->terms) }}</textarea>
                    </div>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Subtotal</span>
                        <span id="subtotalDisplay" class="font-bold text-white">Rp0</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-slate-400">Diskon (Rp)</span>
                        <input type="number" step="0.01" min="0" name="discount_amount" id="discountInput" value="{{ old('discount_amount', $invoice->discount_amount ?? 0) }}" oninput="recalcTotals()"
                            class="w-40 text-right rounded-lg bg-slate-900 border border-slate-800 px-3 py-1.5 text-sm text-white">
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-slate-400">Pajak / PPN (%)</span>
                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="taxRateInput" value="{{ old('tax_rate', $invoice->tax_rate ?? 0) }}" oninput="recalcTotals()"
                            class="w-40 text-right rounded-lg bg-slate-900 border border-slate-800 px-3 py-1.5 text-sm text-white">
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Nominal Pajak</span>
                        <span id="taxDisplay" class="font-semibold text-slate-200">Rp0</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-slate-800 text-base">
                        <span class="font-bold text-white">Total Tagihan</span>
                        <span id="grandTotalDisplay" class="font-extrabold text-cyan-400">Rp0</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-sm">Simpan Invoice</button>
            <a href="{{ route('invoices.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 font-semibold text-sm">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const catalogItems = @json($catalogItems ?? []);
    let itemIndex = {{ count($existingItems) }};

    function formatRp(num) {
        return 'Rp' + Math.round(num).toLocaleString('id-ID');
    }

    function renderCatalogOptions(dropdown, query, inputEl) {
        const q = (query || '').toLowerCase().trim();
        const matches = catalogItems.filter(item =>
            !q ||
            item.label.toLowerCase().includes(q) ||
            (item.platform && item.platform.toLowerCase().includes(q))
        );

        dropdown.innerHTML = '';

        if (matches.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2.5 text-xs text-slate-400';
            empty.textContent = 'Tidak ada layanan yang cocok — tetap bisa isi manual.';
            dropdown.appendChild(empty);
            return;
        }

        matches.slice(0, 20).forEach(item => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left px-3 py-2.5 hover:bg-slate-800 transition flex items-start justify-between gap-3';
            btn.innerHTML = `
                <div class="min-w-0">
                    <div class="text-xs font-bold text-white truncate">${escapeHtml(item.label)}</div>
                    <div class="text-[11px] text-slate-400 truncate">${escapeHtml(item.platform || '')}</div>
                </div>
                <div class="text-xs font-bold text-cyan-400 whitespace-nowrap">${item.price > 0 ? formatRp(item.price) : 'Custom'}</div>
            `;
            btn.addEventListener('mousedown', function (e) {
                e.preventDefault();
                inputEl.value = item.label;
                const row = inputEl.closest('.item-row');
                const priceInput = row.querySelector('.price-input');
                if (priceInput && item.price > 0) {
                    priceInput.value = item.price;
                }
                dropdown.classList.add('hidden');
                recalcTotals();
            });
            dropdown.appendChild(btn);
        });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function openCatalog(inputEl) {
        closeAllCatalogs();
        const dropdown = inputEl.closest('.catalog-wrap').querySelector('.catalog-dropdown');
        renderCatalogOptions(dropdown, inputEl.value, inputEl);
        dropdown.classList.remove('hidden');
    }

    function filterCatalog(inputEl) {
        const dropdown = inputEl.closest('.catalog-wrap').querySelector('.catalog-dropdown');
        renderCatalogOptions(dropdown, inputEl.value, inputEl);
        dropdown.classList.remove('hidden');
    }

    function closeAllCatalogs() {
        document.querySelectorAll('.catalog-dropdown').forEach(el => el.classList.add('hidden'));
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.catalog-wrap')) {
            closeAllCatalogs();
        }
    });

    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const idx = itemIndex++;
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800';
        row.innerHTML = `
            <div class="sm:col-span-5 relative catalog-wrap">
                <label class="block text-[11px] text-slate-400 mb-1">Deskripsi Jasa / Barang</label>
                <input type="text" name="items[${idx}][description]" required autocomplete="off" placeholder="Ketik untuk cari layanan..."
                    onfocus="openCatalog(this)" oninput="filterCatalog(this)"
                    class="desc-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none">
                <div class="catalog-dropdown hidden absolute left-0 right-0 top-full mt-1 z-30 max-h-60 overflow-y-auto rounded-xl bg-slate-900 border border-slate-700 shadow-2xl divide-y divide-slate-800"></div>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] text-slate-400 mb-1">Satuan</label>
                <input type="text" name="items[${idx}][unit]" value="Paket" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] text-slate-400 mb-1">Qty</label>
                <input type="number" step="0.01" min="0.01" name="items[${idx}][quantity]" value="1" required oninput="recalcTotals()" class="qty-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] text-slate-400 mb-1">Harga Satuan</label>
                <input type="number" step="0.01" min="0" name="items[${idx}][unit_price]" value="0" required oninput="recalcTotals()" class="price-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-1 flex items-end justify-end">
                <button type="button" onclick="removeItemRow(this)" class="px-2.5 py-2 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-bold">✕</button>
            </div>
        `;
        container.appendChild(row);
        recalcTotals();
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length <= 1) return;
        btn.closest('.item-row').remove();
        recalcTotals();
    }

    function recalcTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            subtotal += qty * price;
        });
        const discount = Math.min(subtotal, parseFloat(document.getElementById('discountInput').value) || 0);
        const taxRate = parseFloat(document.getElementById('taxRateInput').value) || 0;
        const taxable = Math.max(0, subtotal - discount);
        const taxAmount = taxable * (taxRate / 100);
        const grandTotal = taxable + taxAmount;

        document.getElementById('subtotalDisplay').textContent = formatRp(subtotal);
        document.getElementById('taxDisplay').textContent = formatRp(taxAmount);
        document.getElementById('grandTotalDisplay').textContent = formatRp(grandTotal);
    }

    recalcTotals();
</script>
@endpush
