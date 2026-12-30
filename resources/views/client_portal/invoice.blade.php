<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->invoice_number }} — Portal Klien</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-zinc-950 min-h-screen">
    <header class="h-16 bg-white border-b border-zinc-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
        <a href="{{ route('client-portal.index') }}" class="text-xs font-bold text-zinc-700 hover:text-zinc-950">&larr; Kembali ke Portal Klien</a>
        <a href="{{ route('client-portal.invoices.pdf', $invoice) }}" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-xs">Unduh PDF</a>
    </header>

    <main class="max-w-4xl mx-auto p-4 sm:p-8 space-y-6">
        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-6">
            <div class="flex flex-wrap justify-between gap-4 border-b border-zinc-200 pb-4">
                <div>
                    <div class="text-xs text-zinc-500 font-bold uppercase tracking-wider">Invoice (Read-Only)</div>
                    <h1 class="text-2xl font-extrabold text-zinc-950 mt-1">{{ $invoice->invoice_number }}</h1>
                    <div class="text-xs text-zinc-500 mt-1">Terbit: {{ $invoice->issue_date->format('d M Y') }} · Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}</div>
                </div>
                <span class="self-start px-3 py-1 rounded-full text-xs font-bold bg-zinc-950 text-white">{{ $invoice->statusLabel() }}</span>
            </div>

            <div class="overflow-x-auto border border-zinc-200 rounded-xl bg-white">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-100 text-xs text-zinc-600 uppercase border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-zinc-950 font-medium">{{ $item->description }}</td>
                                <td class="px-4 py-3 text-zinc-600">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                                <td class="px-4 py-3 text-right text-zinc-700">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-zinc-950">Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <div class="w-full sm:w-72 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-500"><span>Subtotal</span><span>Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-zinc-500"><span>Diskon</span><span>- Rp{{ number_format($invoice->discount_amount, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-zinc-500"><span>Pajak ({{ $invoice->tax_rate }}%)</span><span>Rp{{ number_format($invoice->tax_amount, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between font-bold text-zinc-950 pt-2 border-t border-zinc-200"><span>Total</span><span>Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-zinc-700"><span>Terbayar</span><span>Rp{{ number_format($invoice->paid_amount, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-zinc-950 font-bold"><span>Sisa Tagihan</span><span>Rp{{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
