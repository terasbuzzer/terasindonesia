<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Teras Buzzer Indonesia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-white text-zinc-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 font-extrabold text-2xl tracking-tight text-zinc-950">
                <img src="{{ asset('images/logo.png') }}" alt="terasbuzzerindonesia" class="w-10 h-10 object-contain">
                <span>Teras Buzzer <span class="text-zinc-500 font-semibold">Indonesia</span></span>
            </a>
            <p class="text-zinc-500 text-sm mt-2">Sistem Manajemen Invoice &amp; BAST</p>
        </div>

        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-xl font-bold text-zinc-950 mb-1">Masuk Tim Admin</h1>
            <p class="text-xs text-zinc-500 mb-6">Khusus Super Admin, Admin/Staff, dan Finance menggunakan username &amp; password.</p>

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

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Username atau Email</label>
                    <input id="loginField" type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="superadmin / admin / finance"
                        class="w-full rounded-xl bg-white border border-zinc-300 px-4 py-2.5 text-sm text-zinc-950 focus:border-zinc-950 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                        class="w-full rounded-xl bg-white border border-zinc-300 px-4 py-2.5 text-sm text-zinc-950 focus:border-zinc-950 focus:outline-none">
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-600">
                    <input type="checkbox" name="remember" class="rounded bg-white border-zinc-300 text-zinc-950">
                    Ingat sesi saya
                </label>
                <button type="submit" class="w-full py-3 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-sm transition">
                    Masuk ke Portal Admin
                </button>
            </form>
        </div>

        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 text-xs text-slate-400 space-y-2">
            <div class="font-bold text-slate-200">Akun Demo Internal (Password: <code class="text-cyan-400">password</code>)</div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillLogin('superadmin')" class="text-left p-2 rounded-lg bg-slate-950 hover:border-cyan-500/40 border border-slate-800">
                    <div class="font-semibold text-white">Super Admin</div>
                    <div class="text-[11px] text-cyan-400">superadmin</div>
                </button>
                <button type="button" onclick="fillLogin('admin')" class="text-left p-2 rounded-lg bg-slate-950 hover:border-cyan-500/40 border border-slate-800">
                    <div class="font-semibold text-white">Admin/Staff</div>
                    <div class="text-[11px] text-cyan-400">admin</div>
                </button>
                <button type="button" onclick="fillLogin('finance')" class="text-left p-2 rounded-lg bg-slate-950 hover:border-cyan-500/40 border border-slate-800">
                    <div class="font-semibold text-white">Finance</div>
                    <div class="text-[11px] text-cyan-400">finance</div>
                </button>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-cyan-400">&larr; Kembali ke Company Profile Teras Buzzer</a>
        </div>
    </div>

    <script>
        function fillLogin(username) {
            document.getElementById('loginField').value = username;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
