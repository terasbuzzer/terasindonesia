<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Teras Buzzer Indonesia — Digital Amplification & Social Media Agency')</title>
    <meta name="description" content="@yield('description', 'Teras Buzzer Indonesia adalah agensi amplifikasi digital dan manajemen buzzer berbasis jaringan real user di Indonesia.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $waNumber = '6282119688015';
        $waDisplay = '0821-1968-8015';
    @endphp
    <style>
        :root {
            --bg: #ffffff;
            --bg-soft: #fafafa;
            --card: #f4f4f5;
            --card-hover: #e4e4e7;
            --border: #e4e4e7;
            --border-strong: #d4d4d8;
            --text: #09090b;
            --muted: #52525b;
            --muted-2: #71717a;
            --accent: #09090b;
            --accent-soft: #f4f4f5;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1120px; margin: 0 auto; padding: 0 22px; }

        /* Header */
        header.site {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .nav { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .brand {
            display: inline-flex; align-items: center; gap: 10px;
            font-weight: 800; font-size: 1.05rem; letter-spacing: -.02em; white-space: nowrap;
            color: #09090b;
        }
        .brand-mark {
            width: 32px; height: 32px; border-radius: 10px;
            display: grid; place-items: center;
            background: #09090b;
            color: #ffffff; font-weight: 800; font-size: .82rem; letter-spacing: -.03em;
        }
        .brand span.accent { color: #52525b; font-weight: 600; }
        .nav-links { display: flex; align-items: center; gap: 22px; }
        .nav-links a { color: var(--muted); font-size: .88rem; font-weight: 500; transition: color .2s; }
        .nav-links a:hover { color: #09090b; }
        .nav-links a.nav-portal { color: #09090b; font-weight: 700; }
        .nav-links a.nav-client { color: #3f3f46; font-weight: 600; }
        .nav-cta {
            display: inline-flex; align-items: center; gap: 8px;
            background: #09090b; color: #ffffff !important; font-weight: 700 !important; font-size: .84rem !important;
            padding: 9px 16px; border-radius: 999px; transition: transform .15s, background .2s;
        }
        .nav-cta:hover { transform: translateY(-1px); background: #27272a; }
        .nav-toggle {
            display: none; background: var(--bg-soft); border: 1px solid var(--border);
            color: var(--text); border-radius: 10px; width: 40px; height: 40px;
            place-items: center; cursor: pointer;
        }
        .mobile-menu {
            display: none; flex-direction: column; gap: 8px;
            padding: 14px 22px 20px; border-top: 1px solid var(--border);
            background: #ffffff;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu a {
            padding: 10px 12px; border-radius: 10px; color: var(--muted);
            font-size: .92rem; font-weight: 600;
        }
        .mobile-menu a:hover { background: var(--card); color: #09090b; }
        .mobile-menu .nav-cta { justify-content: center; margin-top: 6px; }
        @media (max-width: 900px) {
            .nav-links { display: none; }
            .nav-toggle { display: grid; }
        }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 8px; justify-content: center;
            padding: 13px 24px; border-radius: 999px; font-weight: 700; font-size: .92rem;
            border: 1px solid transparent; cursor: pointer; transition: transform .15s, background .2s, border-color .2s;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: #09090b; color: #ffffff; }
        .btn-primary:hover { background: #27272a; }
        .btn-ghost { background: #ffffff; color: #09090b; border-color: var(--border-strong); }
        .btn-ghost:hover { border-color: #09090b; background: var(--bg-soft); }

        /* Hero */
        .hero { padding: 84px 0 46px; text-align: center; }
        .hero .pill {
            display: inline-flex; align-items: center; gap: 8px; font-size: .74rem; font-weight: 700;
            color: #18181b; background: var(--card); border: 1px solid var(--border);
            padding: 6px 15px; border-radius: 999px; letter-spacing: .06em; text-transform: uppercase;
        }
        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.35rem); font-weight: 800; letter-spacing: -.03em;
            margin: 22px auto 0; line-height: 1.12; max-width: 860px; color: #09090b;
        }
        .hero h1 em { font-style: normal; color: #3f3f46; text-decoration: underline; text-decoration-color: #d4d4d8; text-underline-offset: 6px; }
        .hero p.lead { color: var(--muted); max-width: 680px; margin: 18px auto 0; font-size: 1.02rem; }
        .hero-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-top: 32px; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: 56px 0 8px; }
        .stat {
            text-align: center; padding: 24px 14px;
            background: var(--bg-soft); border: 1px solid var(--border); border-radius: 18px;
        }
        .stat b { display: block; font-size: 1.55rem; font-weight: 800; color: #09090b; }
        .stat span { display: block; color: var(--muted); font-size: .82rem; margin-top: 4px; }
        @media (max-width: 720px) { .stats { grid-template-columns: 1fr; } }

        /* Section */
        section.block { padding: 62px 0; }
        .section-head { text-align: center; margin-bottom: 40px; }
        .section-head .kicker { color: #52525b; font-weight: 700; font-size: .76rem; letter-spacing: .14em; text-transform: uppercase; }
        .section-head h2 { font-size: clamp(1.6rem, 3.4vw, 2.3rem); font-weight: 800; letter-spacing: -.02em; margin: 10px 0 0; color: #09090b; }
        .section-head p { color: var(--muted); max-width: 600px; margin: 12px auto 0; }

        /* About / Company Profile */
        .about-grid { display: grid; grid-template-columns: 1.15fr .85fr; gap: 22px; align-items: stretch; }
        @media (max-width: 880px) { .about-grid { grid-template-columns: 1fr; } }
        .panel {
            background: var(--bg-soft);
            border: 1px solid var(--border); border-radius: 22px; padding: 30px;
        }
        .panel h3 { margin: 0 0 12px; font-size: 1.32rem; font-weight: 800; letter-spacing: -.02em; color: #09090b; }
        .panel p { margin: 0 0 14px; color: var(--muted); font-size: .95rem; }
        .panel p:last-child { margin-bottom: 0; }
        .badge-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .chip {
            font-size: .78rem; font-weight: 600; color: #18181b;
            background: #ffffff; border: 1px solid var(--border-strong);
            padding: 6px 12px; border-radius: 999px;
        }
        .vm-stack { display: flex; flex-direction: column; gap: 18px; }
        .vm-card {
            background: var(--bg-soft); border: 1px solid var(--border); border-radius: 18px; padding: 24px;
        }
        .vm-card .vm-label {
            display: inline-block; font-size: .72rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: #52525b; margin-bottom: 8px;
        }
        .vm-card h4 { margin: 0 0 8px; font-size: 1.05rem; font-weight: 700; color: #09090b; }
        .vm-card p { margin: 0; color: var(--muted); font-size: .9rem; }
        .vm-list { margin: 0; padding-left: 18px; color: var(--muted); font-size: .88rem; }
        .vm-list li + li { margin-top: 6px; }

        /* Features */
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        @media (max-width: 860px) { .features { grid-template-columns: 1fr; } }
        .feature { background: var(--bg-soft); border: 1px solid var(--border); border-radius: 18px; padding: 26px 24px; transition: border-color .2s; }
        .feature:hover { border-color: #09090b; }
        .feature .ic { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; background: #09090b; color: #ffffff; margin-bottom: 16px; font-weight: 800; }
        .feature h4 { margin: 0 0 6px; font-size: 1.05rem; font-weight: 700; color: #09090b; }
        .feature p { margin: 0; color: var(--muted); font-size: .9rem; }

        /* FAQ */
        .faq-list { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
        .faq-item {
            background: var(--bg-soft); border: 1px solid var(--border); border-radius: 16px; overflow: hidden;
        }
        .faq-item summary {
            list-style: none; cursor: pointer; padding: 18px 22px; font-weight: 700; font-size: .95rem;
            display: flex; align-items: center; justify-content: space-between; gap: 14px; color: #09090b;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after {
            content: '+'; font-size: 1.2rem; color: #09090b; font-weight: 700; flex-shrink: 0;
        }
        .faq-item[open] summary::after { content: '−'; }
        .faq-item .faq-body {
            padding: 0 22px 18px; color: var(--muted); font-size: .9rem; border-top: 1px solid var(--border); padding-top: 14px;
        }

        /* CTA */
        .cta {
            background: #f4f4f5;
            border: 1px solid var(--border-strong); border-radius: 24px; padding: 52px 30px; text-align: center;
        }
        .cta h2 { font-size: clamp(1.5rem, 3.4vw, 2.2rem); font-weight: 800; margin: 0; letter-spacing: -.02em; color: #09090b; }
        .cta p { color: var(--muted); margin: 14px auto 26px; max-width: 560px; }

        /* Footer */
        footer.site { border-top: 1px solid var(--border); padding: 54px 0 110px; margin-top: 40px; background: var(--bg-soft); }
        .foot-grid { display: grid; grid-template-columns: 1.5fr 1fr 1.1fr; gap: 28px; }
        @media (max-width: 900px) { .foot-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .foot-grid { grid-template-columns: 1fr; } }
        .foot-col h5 { margin: 0 0 14px; font-size: .84rem; text-transform: uppercase; letter-spacing: .08em; color: #09090b; }
        .foot-col p, .foot-col li { color: var(--muted); font-size: .86rem; }
        .foot-col ul { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
        .foot-col a:hover { color: #09090b; }
        .foot-bottom {
            margin-top: 34px; padding-top: 22px; border-top: 1px solid var(--border);
            display: flex; flex-wrap: wrap; justify-content: space-between; gap: 14px;
            color: var(--muted-2); font-size: .82rem;
        }

        /* Floating WhatsApp widget (Light Monochrome) */
        .wa-float { position: fixed; right: 22px; bottom: 22px; z-index: 60; display: flex; align-items: center; gap: 12px; }
        @media (max-width: 520px) { .wa-float .wa-label { display: none; } }
        .wa-label {
            background: #ffffff; color: #09090b; border-radius: 999px; padding: 8px 18px 8px 16px;
            border: 1px solid var(--border-strong);
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }
        .wa-label .l1 { display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: .82rem; }
        .wa-label .l1 .dot { width: 8px; height: 8px; border-radius: 50%; background: #09090b; }
        .wa-label .l2 { font-size: .72rem; color: #52525b; }
        .wa-btn {
            width: 58px; height: 58px; border-radius: 50%; background: #09090b; display: grid; place-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.18); transition: transform .15s, background .2s;
        }
        .wa-btn:hover { transform: scale(1.06); background: #27272a; }
        .wa-btn svg { width: 30px; height: 30px; fill: #ffffff; }
    </style>
</head>
<body>
    <header class="site">
        <div class="container nav">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Teras Buzzer Indonesia" style="width:32px;height:32px;object-fit:contain;">
                <span>Teras Buzzer <span class="accent">Indonesia</span></span>
            </a>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#tentang">Tentang Kami</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-cta">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="nav-portal">Login Internal</a>
                    <a href="{{ route('client-access.form') }}" class="nav-cta">Akses Klien</a>
                @endauth
            </nav>

            <button type="button" class="nav-toggle" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleMobileMenu(this)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
        <div class="mobile-menu" id="mobileMenu">
            <a href="{{ route('home') }}#tentang" onclick="closeMobileMenu()">Tentang Kami</a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-cta" onclick="closeMobileMenu()">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" onclick="closeMobileMenu()">Login Internal</a>
                <a href="{{ route('client-access.form') }}" class="nav-cta" onclick="closeMobileMenu()">Akses Klien</a>
            @endauth
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="site" id="kontak">
        <div class="container">
            <div class="foot-grid">
                <div class="foot-col">
                    <div class="brand" style="font-size:1.05rem;">
                        <img src="{{ asset('images/logo.png') }}" alt="Teras Buzzer Indonesia" style="width:32px;height:32px;object-fit:contain;">
                        <span>Teras Buzzer <span class="accent">Indonesia</span></span>
                    </div>
                    <p style="margin:12px 0 0;">
                        Agensi digital amplification dan manajemen buzzer berbasis jaringan real user di seluruh Indonesia. Membantu brand, UMKM, kreator, dan kampanye membangun percakapan digital yang terukur.
                    </p>
                </div>

                <div class="foot-col">
                    <h5>Navigasi</h5>
                    <ul>
                        <li><a href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                        <li><a href="{{ route('client-access.form') }}">Akses Klien (Cek Invoice &amp; BAST)</a></li>
                        <li><a href="{{ route('login') }}">Login Internal</a></li>
                    </ul>
                </div>

                <div class="foot-col">
                    <h5>Kontak</h5>
                    <ul>
                        <li>WhatsApp: <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">{{ $waDisplay }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="foot-bottom">
                <div>&copy; {{ date('Y') }} Teras Buzzer Indonesia. Seluruh hak cipta dilindungi.</div>
                <div>Digital Amplification &amp; Social Media Campaign Partner</div>
            </div>
        </div>
    </footer>

    <a class="wa-float" href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Teras Buzzer Indonesia! Saya ingin konsultasi mengenai kerja sama campaign digital.') }}" target="_blank" rel="noopener">
        <span class="wa-label">
            <span class="l1"><span class="dot"></span>Konsultasi Aktif</span>
            <span class="l2">{{ $waDisplay }}</span>
        </span>
        <span class="wa-btn" aria-label="Chat WhatsApp Teras Buzzer Indonesia">
            <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M16.04 4C9.96 4 5 8.95 5 15.03c0 2.12.6 4.1 1.64 5.79L5 28l7.36-1.6a11 11 0 0 0 3.68.63h.01C22.13 27.03 27 22.08 27 16S22.12 4 16.04 4Zm0 20.2h-.01a9.13 9.13 0 0 1-3.4-.68l-.24-.1-4.37.95.94-4.25-.16-.26a9.1 9.1 0 0 1-1.4-4.85 9.14 9.14 0 0 1 15.6-6.46 9.05 9.05 0 0 1 2.7 6.46c0 5.04-4.1 9.14-9.16 9.14Zm5.02-6.85c-.27-.14-1.63-.8-1.88-.9-.25-.09-.43-.14-.62.14-.18.27-.71.9-.87 1.08-.16.18-.32.2-.6.07-.27-.14-1.16-.43-2.22-1.37-.82-.73-1.37-1.63-1.53-1.9-.16-.28-.02-.43.12-.57.12-.12.27-.32.41-.48.14-.16.18-.27.27-.46.09-.18.05-.34-.02-.48-.07-.14-.62-1.5-.85-2.05-.22-.53-.45-.46-.62-.47l-.53-.01c-.18 0-.48.07-.73.34-.25.27-.96.94-.96 2.29s.98 2.65 1.12 2.84c.14.18 1.94 2.96 4.7 4.15.66.28 1.17.45 1.57.58.66.21 1.26.18 1.73.11.53-.08 1.63-.67 1.86-1.31.23-.64.23-1.19.16-1.31-.07-.12-.25-.18-.52-.32Z"/></svg>
        </span>
    </a>

    <script>
        function toggleMobileMenu(btn) {
            var menu = document.getElementById('mobileMenu');
            var open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        function closeMobileMenu() {
            var menu = document.getElementById('mobileMenu');
            if (menu) menu.classList.remove('open');
        }
    </script>
    @stack('scripts')
</body>
</html>
