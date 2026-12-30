<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Invoice & BAST — Teras Buzzer')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        /* Konsistensi tema monokrom untuk seluruh halaman admin */
        main .bg-slate-900, header .bg-slate-900 { background-color: #fafafa !important; }
        main .bg-slate-950, header .bg-slate-950 { background-color: #ffffff !important; }
        main .bg-slate-800, header .bg-slate-800 { background-color: #f4f4f5 !important; }
        main .border-slate-800, main .border-slate-700, header .border-slate-800, header .border-slate-700 { border-color: #e4e4e7 !important; }
        main .text-white, header .text-white { color: #09090b !important; }
        main .text-slate-100, main .text-slate-200, main .text-slate-300 { color: #27272a !important; }
        main .text-slate-400, main .text-slate-500 { color: #71717a !important; }
        main .bg-cyan-400, main .bg-cyan-500, header .bg-cyan-400, header .bg-cyan-500 { background-color: #09090b !important; color: #ffffff !important; }
        main .text-cyan-400, main .text-cyan-300 { color: #09090b !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-zinc-950 min-h-screen antialiased">
    @php
        $user = auth()->user();
        $navItem = fn (string $pattern) => request()->routeIs($pattern)
            ? 'bg-zinc-950 text-white border-zinc-950'
            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 border-transparent';
    @endphp

    <div class="flex min-h-screen">
        <!-- Sidebar Desktop -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-zinc-50 border-r border-zinc-200 flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-zinc-200">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-extrabold text-lg tracking-tight text-zinc-950">
                    <img src="{{ asset('images/logo.png') }}" alt="terasbuzzerindonesia" class="w-8 h-8 object-contain">
                    <span>Teras <span class="text-zinc-500 font-semibold">Buzzer</span></span>
                </a>
                <button type="button" onclick="toggleSidebar()" class="lg:hidden text-zinc-500 hover:text-zinc-950 p-1">✕</button>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 text-sm">
                <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('dashboard') }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('invoices.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('invoices.*') }}">
                    <span>Invoice</span>
                </a>
                <a href="{{ route('basts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('basts.*') }}">
                    <span>BAST</span>
                </a>
                <a href="{{ route('projects.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('projects.*') }}">
                    <span>Proyek</span>
                </a>
                @if ($user->hasRole(['super_admin', 'admin', 'finance']))
                    <a href="{{ route('clients.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('clients.*') }}">
                        <span>Data Klien</span>
                    </a>
                @endif
                <a href="{{ route('archive.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('archive.*') }}">
                    <span>Arsip &amp; Pencarian</span>
                </a>

                @if ($user->hasRole(['super_admin', 'admin', 'finance']))
                    <div class="pt-4 px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Sistem &amp; Audit</div>
                    <a href="{{ route('activity-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('activity-logs.*') }}">
                        <span>Log Aktivitas</span>
                    </a>
                @endif

                @if ($user->isSuperAdmin())
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border font-medium {{ $navItem('users.*') }}">
                        <span>Manajemen User</span>
                    </a>
                @endif

                <div class="pt-4 px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Website</div>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl border border-transparent text-slate-400 hover:bg-slate-800/70 hover:text-white font-medium">
                    <span>Company Profile</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-900/70">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-xs text-cyan-400 font-medium">{{ $user->roleLabel() }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-800 hover:bg-rose-500/20 hover:text-rose-300 text-slate-300 text-xs font-semibold transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="h-16 bg-slate-900/80 backdrop-blur border-b border-slate-800 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg bg-slate-800 text-slate-200" aria-label="Menu">
                        ☰
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-white truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                        <div class="font-bold mb-1">Terjadi kesalahan:</div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }
    </script>
    @stack('scripts')
</body>
</html>
