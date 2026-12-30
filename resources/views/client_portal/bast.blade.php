<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bast->bast_number }} — Portal Klien</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-zinc-950 min-h-screen">
    <header class="h-16 bg-white border-b border-zinc-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
        <a href="{{ route('client-portal.index') }}" class="text-xs font-bold text-zinc-700 hover:text-zinc-950">&larr; Kembali ke Portal Klien</a>
        <a href="{{ route('client-portal.basts.pdf', $bast) }}" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-xs">Unduh PDF</a>
    </header>

    <main class="max-w-4xl mx-auto p-4 sm:p-8 space-y-6">
        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-6">
            <div class="flex flex-wrap justify-between gap-4 border-b border-zinc-200 pb-4">
                <div>
                    <div class="text-xs text-zinc-500 font-bold uppercase tracking-wider">Berita Acara Serah Terima (Read-Only)</div>
                    <h1 class="text-2xl font-extrabold text-zinc-950 mt-1">{{ $bast->bast_number }}</h1>
                    <div class="text-xs text-zinc-500 mt-1">Tanggal Serah Terima: {{ $bast->handover_date->format('d M Y') }} · Kondisi: {{ $bast->conditionLabel() }}</div>
                </div>
                <span class="self-start px-3 py-1 rounded-full text-xs font-bold bg-zinc-950 text-white">{{ $bast->statusLabel() }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-white border border-zinc-200">
                    <div class="text-xs text-zinc-500 font-bold">PIHAK PERTAMA</div>
                    <div class="font-bold text-zinc-950 mt-1">{{ $bast->first_party_name }}</div>
                    <div class="text-xs text-zinc-500">{{ $bast->first_party_position }} — {{ $bast->first_party_company }}</div>
                </div>
                <div class="p-4 rounded-xl bg-white border border-zinc-200">
                    <div class="text-xs text-zinc-500 font-bold">PIHAK KEDUA</div>
                    <div class="font-bold text-zinc-950 mt-1">{{ $bast->second_party_name }}</div>
                    <div class="text-xs text-zinc-500">{{ $bast->second_party_position }} — {{ $bast->second_party_company }}</div>
                </div>
            </div>

            <div class="overflow-x-auto border border-zinc-200 rounded-xl bg-white">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-100 text-xs text-zinc-600 uppercase border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3">Pekerjaan / Barang</th>
                            <th class="px-4 py-3">Spesifikasi</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @foreach ($bast->items as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-zinc-950">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 text-xs text-zinc-500">{{ $item->specification ?: '-' }}</td>
                                <td class="px-4 py-3 text-zinc-700">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                                <td class="px-4 py-3 text-xs font-semibold text-zinc-900">{{ $item->condition }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
