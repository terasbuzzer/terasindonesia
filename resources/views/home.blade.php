@extends('layouts.app')

@section('title', 'Teras Buzzer Indonesia — Portal Invoice & BAST')
@section('description', 'Portal resmi Teras Buzzer Indonesia untuk cek Invoice (DP & Lunas) serta dokumen BAST klien.')

@section('content')
    <section class="hero">
        <div class="container">
            <span class="pill">Portal Resmi · Teras Buzzer Indonesia</span>
            <h1>Cek Status Invoice &amp; Dokumen BAST Bersama <em>Teras Buzzer Indonesia</em></h1>
            <p class="lead">
                Pantau tagihan Invoice 1 (DP) hingga pelunasan secara transparan. Dokumen BAST akan tersedia otomatis setelah pembayaran dinyatakan lunas.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('client-access.form') }}">Cek Invoice &amp; BAST</a>
                <a class="btn btn-ghost" href="#tentang">Tentang Kami</a>
            </div>
        </div>
    </section>

    <section class="block" id="tentang">
        <div class="container">
            <div class="section-head">
                <div class="kicker">Tentang Perusahaan</div>
                <h2>Teras Buzzer Indonesia</h2>
                <p>Agensi amplifikasi digital dan manajemen buzzer berbasis jaringan real user di seluruh Indonesia.</p>
            </div>

            <div class="about-grid">
                <article class="panel" style="background:#fafafa; box-shadow:0 4px 20px rgba(9,9,11,.04);">
                    <h3>Siapa Kami?</h3>
                    <p>
                        <strong>Teras Buzzer Indonesia</strong> adalah mitra strategis amplifikasi digital yang menghubungkan
                        brand, UMKM, dan kampanye publik dengan jaringan interaksi organik dari pengguna asli di Indonesia.
                    </p>
                    <p>
                        Setiap kerja sama dilengkapi sistem administrasi yang transparan melalui portal klien untuk memantau
                        Invoice 1 (DP), status pelunasan, hingga penerbitan BAST.
                    </p>
                </article>

                <div class="vm-stack">
                    <div class="vm-card" style="background:#fafafa; box-shadow:0 4px 20px rgba(9,9,11,.04);">
                        <span class="vm-label">Visi</span>
                        <h4>Mitra Amplifikasi Digital Terpercaya</h4>
                        <p>Menghadirkan interaksi organik yang kredibel, terarah, dan berdampak nyata bagi pertumbuhan brand.</p>
                    </div>
                    <div class="vm-card" style="background:#09090b; color:#ffffff; border-color:#09090b; box-shadow:0 10px 28px rgba(9,9,11,.14);">
                        <span class="vm-label" style="color:#a1a1aa;">Alur Dokumen Klien</span>
                        <ul class="vm-list" style="color:#e4e4e7; list-style:none; padding-left:0; margin-top:10px; display:grid; gap:10px;">
                            <li style="display:flex; gap:10px; align-items:flex-start;"><span style="background:#27272a; color:#fff; font-weight:700; font-size:.72rem; padding:2px 7px; border-radius:6px;">01</span><span>Masuk ke <strong style="color:#fff;">Akses Klien</strong> menggunakan kode unik perusahaan.</span></li>
                            <li style="display:flex; gap:10px; align-items:flex-start;"><span style="background:#27272a; color:#fff; font-weight:700; font-size:.72rem; padding:2px 7px; border-radius:6px;">02</span><span>Cek status <strong style="color:#fff;">Invoice 1 (DP)</strong> dan pelunasan secara real-time.</span></li>
                            <li style="display:flex; gap:10px; align-items:flex-start;"><span style="background:#27272a; color:#fff; font-weight:700; font-size:.72rem; padding:2px 7px; border-radius:6px;">03</span><span>Unduh <strong style="color:#fff;">BAST</strong> otomatis setelah pembayaran dinyatakan <strong style="color:#fff;">Lunas</strong>.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection