@extends('layouts.admin')

@section('page_title', $bast->exists ? 'Edit BAST ' . $bast->bast_number : 'Buat BAST Baru')

@section('content')
    @php
        $defaultItems = ! empty($prefillItems)
            ? $prefillItems
            : [['item_name' => '', 'specification' => '', 'quantity' => 1, 'unit' => 'Paket', 'condition' => 'Baik & Sesuai', 'notes' => '']];

        $existingItems = old('items', $bast->exists
            ? $bast->items->map(fn ($i) => [
                'item_name' => $i->item_name,
                'specification' => $i->specification,
                'quantity' => (float) $i->quantity,
                'unit' => $i->unit,
                'condition' => $i->condition,
                'notes' => $i->notes,
            ])->toArray()
            : $defaultItems
        );
    @endphp

    @if (! $bast->exists)
        <div class="mb-6 bg-slate-900 border border-emerald-500/30 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold text-emerald-400 uppercase">Generate Otomatis dari Proyek</div>
                <div class="text-xs text-slate-400">Pilih proyek untuk mengisi otomatis data klien, pihak kedua, dan rincian pekerjaan.</div>
            </div>
            <div class="flex items-center gap-2">
                <select id="autoProjectSelect" class="rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-xs text-white">
                    <option value="">-- Pilih Proyek --</option>
                    @foreach ($projects as $p)
                        <option value="{{ $p->id }}" @selected(request('project_id') == $p->id)>{{ $p->code }} — {{ $p->name }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="generateFromProject()" class="px-3.5 py-2 rounded-xl bg-emerald-400 text-slate-950 font-bold text-xs">Isi Otomatis</button>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ $bast->exists ? route('basts.update', $bast) : route('basts.store') }}" class="space-y-6">
        @csrf
        @if ($bast->exists) @method('PUT') @endif

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h2 class="font-bold text-white text-sm">Informasi Dokumen BAST</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor BAST *</label>
                    <input type="text" name="bast_number" value="{{ old('bast_number', $bast->bast_number) }}" required
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Serah Terima *</label>
                    <input type="date" name="handover_date" value="{{ old('handover_date', $bast->handover_date?->format('Y-m-d')) }}" required
                        style="color-scheme: dark;" onclick="this.showPicker && this.showPicker()"
                        class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white cursor-pointer focus:border-emerald-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Status *</label>
                    <select name="status" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        @foreach (\App\Models\Bast::STATUSES as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('status', $bast->status) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Klien *</label>
                    <select id="clientSelect" name="client_id" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Klien --</option>
                        @foreach ($clients as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id', $bast->client_id) == $c->id)>{{ $c->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Proyek (Opsional)</label>
                    <select id="projectSelect" name="project_id" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Tanpa Proyek --</option>
                        @foreach ($projects as $p)
                            <option value="{{ $p->id }}" @selected(old('project_id', $bast->project_id) == $p->id)>{{ $p->code }} — {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Invoice Lunas (Otomatis isi Klien &amp; Proyek)</label>
                    <select id="invoiceSelect" name="invoice_id" onchange="autoFillFromInvoice(this)" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Invoice Lunas --</option>
                        @foreach ($invoices as $inv)
                            <option value="{{ $inv->id }}" data-client-id="{{ $inv->client_id }}" data-project-id="{{ $inv->project_id }}" @selected(old('invoice_id', $bast->invoice_id) == $inv->id)>
                                {{ $inv->invoice_number }} — {{ $inv->client?->company_name }} (Lunas)
                            </option>
                        @endforeach
                    </select>
                    <script>
                        function autoFillFromInvoice(sel) {
                            const opt = sel.options[sel.selectedIndex];
                            if (!opt || !opt.value) return;
                            const clientId = opt.getAttribute('data-client-id');
                            const projectId = opt.getAttribute('data-project-id');
                            if (clientId) document.getElementById('clientSelect').value = clientId;
                            if (projectId) document.getElementById('projectSelect').value = projectId;
                        }
                    </script>
                </div>
            </div>
        </div>

        <!-- Pihak Pertama & Kedua -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                <h3 class="font-bold text-cyan-400 text-sm">Pihak Pertama (Yang Menyerahkan)</h3>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Nama Lengkap *</label>
                    <input type="text" name="first_party_name" value="{{ old('first_party_name', $bast->first_party_name) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Jabatan *</label>
                    <input type="text" name="first_party_position" value="{{ old('first_party_position', $bast->first_party_position) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Perusahaan *</label>
                    <input type="text" name="first_party_company" value="{{ old('first_party_company', $bast->first_party_company) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                <h3 class="font-bold text-emerald-400 text-sm">Pihak Kedua (Yang Menerima)</h3>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Nama Lengkap *</label>
                    <input type="text" name="second_party_name" value="{{ old('second_party_name', $bast->second_party_name) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Jabatan *</label>
                    <input type="text" name="second_party_position" value="{{ old('second_party_position', $bast->second_party_position) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Perusahaan *</label>
                    <input type="text" name="second_party_company" value="{{ old('second_party_company', $bast->second_party_company) }}" required class="w-full rounded-xl bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white">
                </div>
            </div>
        </div>

        <!-- Rincian Barang / Pekerjaan -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-white text-sm">Rincian Barang / Pekerjaan yang Diserahterimakan</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Ketik pada kolom nama pekerjaan/barang untuk memilih layanan yang tersedia atau isi manual.</p>
                </div>
                <button type="button" onclick="addBastItem()" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-xs font-bold">+ Tambah Rincian</button>
            </div>

            <div class="space-y-3" id="bastItemsContainer">
                @foreach ($existingItems as $idx => $item)
                    <div class="bast-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800">
                        <div class="sm:col-span-3 relative catalog-wrap">
                            <label class="block text-[11px] text-slate-400 mb-1">Nama Pekerjaan / Barang *</label>
                            <input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item['item_name'] ?? '' }}" required
                                autocomplete="off" placeholder="Ketik untuk cari layanan..."
                                onfocus="openBastCatalog(this)" oninput="filterBastCatalog(this)"
                                class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                            <div class="catalog-dropdown hidden absolute left-0 right-0 top-full mt-1 z-30 max-h-60 overflow-y-auto rounded-xl bg-slate-900 border border-slate-700 shadow-2xl divide-y divide-slate-800"></div>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] text-slate-400 mb-1">Spesifikasi / Output</label>
                            <input type="text" name="items[{{ $idx }}][specification]" value="{{ $item['specification'] ?? '' }}" class="spec-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] text-slate-400 mb-1">Qty</label>
                            <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-2 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-slate-400 mb-1">Satuan</label>
                            <input type="text" name="items[{{ $idx }}][unit]" value="{{ $item['unit'] ?? 'Paket' }}" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-slate-400 mb-1">Kondisi</label>
                            <input type="text" name="items[{{ $idx }}][condition]" value="{{ $item['condition'] ?? 'Baik & Sesuai' }}" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
                        </div>
                        <div class="sm:col-span-1 flex items-end justify-end">
                            <button type="button" onclick="removeBastItem(this)" class="px-2.5 py-2 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-bold">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-800">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kondisi Umum Serah Terima *</label>
                    <select name="condition_status" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                        @foreach (\App\Models\Bast::CONDITIONS as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('condition_status', $bast->condition_status) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Keterangan Tambahan</label>
                    <input type="text" name="notes" value="{{ old('notes', $bast->notes) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Ringkasan Berita Acara</label>
                <textarea name="summary" rows="3" class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-2.5 text-sm text-white">{{ old('summary', $bast->summary) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-sm">Simpan BAST</button>
            <a href="{{ route('basts.index') }}" class="px-6 py-3 rounded-xl bg-slate-800 text-slate-300 font-semibold text-sm">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const bastCatalogItems = @json($catalogItems ?? []);
    let bastIdx = {{ count($existingItems) }};

    function generateFromProject() {
        const pid = document.getElementById('autoProjectSelect').value;
        if (!pid) return;
        window.location.href = '{{ route('basts.create') }}?project_id=' + encodeURIComponent(pid);
    }

    function escapeHtmlBast(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function renderBastCatalogOptions(dropdown, query, inputEl) {
        const q = (query || '').toLowerCase().trim();
        const matches = bastCatalogItems.filter(item =>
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
            btn.className = 'w-full text-left px-3 py-2.5 hover:bg-slate-800 transition block';
            btn.innerHTML = `
                <div class="text-xs font-bold text-white truncate">${escapeHtmlBast(item.label)}</div>
                <div class="text-[11px] text-slate-400 truncate">${escapeHtmlBast(item.platform || '')}</div>
            `;
            btn.addEventListener('mousedown', function (e) {
                e.preventDefault();
                inputEl.value = item.label;
                const row = inputEl.closest('.bast-row');
                const specInput = row.querySelector('.spec-input');
                if (specInput && item.description) {
                    specInput.value = item.description;
                }
                dropdown.classList.add('hidden');
            });
            dropdown.appendChild(btn);
        });
    }

    function openBastCatalog(inputEl) {
        closeAllBastCatalogs();
        const dropdown = inputEl.closest('.catalog-wrap').querySelector('.catalog-dropdown');
        renderBastCatalogOptions(dropdown, inputEl.value, inputEl);
        dropdown.classList.remove('hidden');
    }

    function filterBastCatalog(inputEl) {
        const dropdown = inputEl.closest('.catalog-wrap').querySelector('.catalog-dropdown');
        renderBastCatalogOptions(dropdown, inputEl.value, inputEl);
        dropdown.classList.remove('hidden');
    }

    function closeAllBastCatalogs() {
        document.querySelectorAll('.catalog-dropdown').forEach(el => el.classList.add('hidden'));
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.catalog-wrap')) {
            closeAllBastCatalogs();
        }
    });

    function addBastItem() {
        const idx = bastIdx++;
        const row = document.createElement('div');
        row.className = 'bast-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800';
        row.innerHTML = `
            <div class="sm:col-span-3 relative catalog-wrap">
                <label class="block text-[11px] text-slate-400 mb-1">Nama Pekerjaan / Barang *</label>
                <input type="text" name="items[${idx}][item_name]" required autocomplete="off" placeholder="Ketik untuk cari layanan..."
                    onfocus="openBastCatalog(this)" oninput="filterBastCatalog(this)"
                    class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                <div class="catalog-dropdown hidden absolute left-0 right-0 top-full mt-1 z-30 max-h-60 overflow-y-auto rounded-xl bg-slate-900 border border-slate-700 shadow-2xl divide-y divide-slate-800"></div>
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] text-slate-400 mb-1">Spesifikasi / Output</label>
                <input type="text" name="items[${idx}][specification]" class="spec-input w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-1">
                <label class="block text-[11px] text-slate-400 mb-1">Qty</label>
                <input type="number" step="0.01" min="0.01" name="items[${idx}][quantity]" value="1" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-2 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] text-slate-400 mb-1">Satuan</label>
                <input type="text" name="items[${idx}][unit]" value="Paket" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] text-slate-400 mb-1">Kondisi</label>
                <input type="text" name="items[${idx}][condition]" value="Baik & Sesuai" required class="w-full rounded-lg bg-slate-900 border border-slate-800 px-3 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-1 flex items-end justify-end">
                <button type="button" onclick="removeBastItem(this)" class="px-2.5 py-2 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-bold">✕</button>
            </div>
        `;
        document.getElementById('bastItemsContainer').appendChild(row);
    }

    function removeBastItem(btn) {
        if (document.querySelectorAll('.bast-row').length <= 1) return;
        btn.closest('.bast-row').remove();
    }
</script>
@endpush
