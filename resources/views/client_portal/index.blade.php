<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Klien — {{ $client->company_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-zinc-950 min-h-screen">
    <header class="h-16 bg-white border-b border-zinc-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
        <div class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.png') }}" alt="terasbuzzerindonesia" class="w-9 h-9 object-contain shrink-0">
            <div class="min-w-0">
                <div class="font-bold text-sm text-zinc-950 truncate">{{ $client->company_name }}</div>
                <div class="text-[11px] text-zinc-500 font-mono truncate">Portal Klien · {{ $client->access_code }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('client-portal.logout') }}">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-950 hover:text-white text-zinc-800 text-xs font-semibold border border-zinc-200 transition">Keluar Portal</button>
        </form>
    </header>

    <main class="max-w-6xl mx-auto p-4 sm:p-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-5">
                <div class="text-xs text-zinc-500 uppercase font-semibold">Total Tagihan</div>
                <div class="text-2xl font-extrabold text-zinc-950 mt-1">Rp{{ number_format($totalTransaction, 0, ',', '.') }}</div>
            </div>
            <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-5">
                <div class="text-xs text-zinc-500 uppercase font-semibold">Sudah Dibayar</div>
                <div class="text-2xl font-extrabold text-zinc-800 mt-1">Rp{{ number_format($totalPaid, 0, ',', '.') }}</div>
            </div>
            <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-5">
                <div class="text-xs text-zinc-500 uppercase font-semibold">Sisa Tagihan</div>
                <div class="text-2xl font-extrabold text-zinc-950 mt-1">Rp{{ number_format($totalOutstanding, 0, ',', '.') }}</div>
            </div>
        </div>

        <form method="GET" class="flex gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor invoice atau BAST..."
                class="flex-1 rounded-xl bg-white border border-zinc-300 px-4 py-2.5 text-sm text-zinc-950 focus:border-zinc-950 focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-sm font-semibold">Cari</button>
        </form>

        <div class="bg-white border border-zinc-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 bg-zinc-50 font-bold text-sm text-zinc-950">Daftar Invoice ({{ $invoices->count() }})</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 uppercase border-b border-zinc-200">
                        <tr>
                            <th class="px-5 py-3">No. Invoice</th>
                            <th class="px-5 py-3">Proyek</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse ($invoices as $inv)
                            <tr class="hover:bg-zinc-50">
                                <td class="px-5 py-3 font-bold text-zinc-950"><a href="{{ route('client-portal.invoices.show', $inv) }}" class="hover:underline">{{ $inv->invoice_number }}</a></td>
                                <td class="px-5 py-3 text-zinc-700">{{ $inv->project?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-xs text-zinc-500">{{ $inv->issue_date->format('d M Y') }}</td>
                                <td class="px-5 py-3 font-semibold text-zinc-950">Rp{{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-800 border border-zinc-200">{{ $inv->statusLabel() }}</span>
                                </td>
                                <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('client-portal.invoices.show', $inv) }}" class="text-xs text-zinc-600 hover:text-zinc-950 font-semibold hover:underline">Lihat</a>
                                    <a href="{{ route('client-portal.invoices.pdf', $inv) }}" class="text-xs text-zinc-950 font-bold hover:underline">Unduh PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-6 text-center text-zinc-500">Belum ada invoice.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 bg-zinc-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                <span class="font-bold text-sm text-zinc-950">Daftar BAST ({{ $basts->count() }})</span>
                <span class="text-xs text-zinc-500">BAST muncul otomatis setelah pembayaran invoice terkait lunas.</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 uppercase border-b border-zinc-200">
                        <tr>
                            <th class="px-5 py-3">No. BAST</th>
                            <th class="px-5 py-3">Proyek</th>
                            <th class="px-5 py-3">Tanggal Serah Terima</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse ($basts as $bast)
                            <tr class="hover:bg-zinc-50">
                                <td class="px-5 py-3 font-bold text-zinc-950"><a href="{{ route('client-portal.basts.show', $bast) }}" class="hover:underline">{{ $bast->bast_number }}</a></td>
                                <td class="px-5 py-3 text-zinc-700">{{ $bast->project?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-xs text-zinc-500">{{ $bast->handover_date->format('d M Y') }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-800 border border-zinc-200">{{ $bast->statusLabel() }}</span>
                                </td>
                                <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('client-portal.basts.show', $bast) }}" class="text-xs text-zinc-600 hover:text-zinc-950 font-semibold hover:underline">Lihat</a>
                                    <a href="{{ route('client-portal.basts.pdf', $bast) }}" class="text-xs text-zinc-950 font-bold hover:underline">Unduh PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-6 text-center text-zinc-500">Belum ada BAST.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
