<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Klien — Teras Buzzer Indonesia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-zinc-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-3 font-extrabold text-2xl tracking-tight text-zinc-950">
                <img src="{{ asset('images/logo.png') }}" alt="Teras Buzzer Indonesia" class="h-14 w-14 object-contain">
                <span>Teras Buzzer <span class="text-zinc-500 font-semibold">Indonesia</span></span>
            </a>
            <p class="text-zinc-500 text-sm mt-1.5">Cek Invoice (DP &amp; Lunas) serta Dokumen BAST</p>
        </div>

        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-xl font-bold text-zinc-950 mb-1">Masukkan Kode Akses Klien</h1>
            <p class="text-xs text-zinc-500 mb-6">Tanpa username atau password. Masukkan kode unik (contoh: <code class="text-zinc-900 font-semibold">DOC-2026-001-TRX892</code>) dari tim Teras Buzzer Indonesia.</p>

            @if (session('success'))
                <div class="mb-4 rounded-xl border border-zinc-300 bg-zinc-100 px-4 py-3 text-xs text-zinc-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-zinc-900 bg-zinc-900 px-4 py-3 text-xs text-white">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('client-access.authenticate') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kode Akses Klien</label>
                    <input id="accessCodeInput" type="text" name="access_code" value="{{ old('access_code') }}" required autofocus placeholder="DOC-2026-001-TRX892"
                        class="w-full rounded-xl bg-white border border-zinc-300 px-4 py-3 text-center font-mono text-base tracking-wider uppercase text-zinc-950 focus:border-zinc-950 focus:outline-none">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-sm transition">
                    Buka Dokumen Saya
                </button>
            </form>
        </div>

        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs text-zinc-600 space-y-2">
            <div class="font-bold text-zinc-900">Kode Demo Klien</div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="document.getElementById('accessCodeInput').value='DOC-2026-001-TRX892'" class="text-left p-2.5 rounded-lg bg-white hover:border-zinc-900 border border-zinc-200 transition">
                    <div class="font-semibold text-zinc-950 truncate">PT Nusantara Digital</div>
                    <div class="font-mono text-[11px] text-zinc-600">DOC-2026-001-TRX892</div>
                </button>
                <button type="button" onclick="document.getElementById('accessCodeInput').value='DOC-2026-002-TRX547'" class="text-left p-2.5 rounded-lg bg-white hover:border-zinc-900 border border-zinc-200 transition">
                    <div class="font-semibold text-zinc-950 truncate">CV Kopi Senja</div>
                    <div class="font-mono text-[11px] text-zinc-600">DOC-2026-002-TRX547</div>
                </button>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs text-zinc-500 hover:text-zinc-950">&larr; Kembali ke Company Profile terasbuzzerindonesia</a>
        </div>
    </div>
</body>
</html>
