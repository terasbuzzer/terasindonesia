<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $bast->bast_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; margin: 0; padding: 24px; }
        .header { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .logo-box { display: inline-block; background: #0f172a; color: #4cc9f0; font-weight: bold; font-size: 14px; padding: 7px 11px; border-radius: 6px; margin-bottom: 5px; }
        .company-name { font-size: 16px; font-weight: bold; color: #0f172a; }
        .muted { color: #64748b; font-size: 10px; }
        .title-block { text-align: center; margin: 14px 0 18px; }
        .title-block h1 { font-size: 16px; margin: 0; text-transform: uppercase; letter-spacing: .5px; }
        .party-box { width: 100%; margin-bottom: 14px; border: 1px solid #e2e8f0; background: #f8fafc; padding: 10px 12px; border-radius: 6px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 14px 0 18px; }
        .items-table th { background: #0f172a; color: #fff; padding: 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        .items-table td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .sig-grid { width: 100%; margin-top: 28px; }
        .sig-grid td { width: 50%; text-align: center; vertical-align: top; }
        .sig-grid img { max-height: 68px; margin: 6px auto; }
        .footer { margin-top: 28px; border-top: 1px solid #cbd5e1; padding-top: 8px; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="60%">
                @if (extension_loaded('gd'))
                    <img src="{{ public_path('images/logo.png') }}" alt="Teras Buzzer Indonesia" style="width:44px;height:44px;object-fit:contain;">
                @else
                    <div class="logo-box">TB</div>
                @endif
                <div class="company-name">Teras Buzzer</div>
                <div class="muted">Digital Amplification &amp; Social Media Agency · WhatsApp: 0821-1968-8015</div>
            </td>
            <td width="40%" style="text-align:right;" valign="top">
                <div><strong>{{ $bast->bast_number }}</strong></div>
                <div class="muted">Tanggal: {{ $bast->handover_date->format('d M Y') }}</div>
                <div class="muted">Status: {{ strtoupper($bast->statusLabel()) }}</div>
            </td>
        </tr>
    </table>

    <div class="title-block">
        <h1>Berita Acara Serah Terima Pekerjaan</h1>
        <div class="muted">Nomor: {{ $bast->bast_number }}</div>
    </div>

    <p>
        Pada hari ini, tanggal <strong>{{ $bast->handover_date->format('d F Y') }}</strong>, kami yang bertanda tangan di bawah ini:
    </p>

    <div class="party-box">
        <div><strong>1. PIHAK PERTAMA (Yang Menyerahkan)</strong></div>
        <div>Nama: {{ $bast->first_party_name }} · Jabatan: {{ $bast->first_party_position }} · Perusahaan: {{ $bast->first_party_company }}</div>
        <div style="margin-top:8px;"><strong>2. PIHAK KEDUA (Yang Menerima)</strong></div>
        <div>Nama: {{ $bast->second_party_name }} · Jabatan: {{ $bast->second_party_position }} · Perusahaan: {{ $bast->second_party_company }}</div>
    </div>

    @if ($bast->summary)
        <p>{{ $bast->summary }}</p>
    @endif

    <table class="items-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama Pekerjaan / Barang</th>
                <th width="30%">Spesifikasi / Output</th>
                <th width="15%">Jumlah</th>
                <th width="20%">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bast->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $item->item_name }}</strong></td>
                    <td class="muted">{{ $item->specification ?: '-' }}</td>
                    <td>{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                    <td>{{ $item->condition }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div><strong>Kondisi Umum Serah Terima:</strong> {{ $bast->conditionLabel() }}</div>
    @if ($bast->notes)
        <div class="muted" style="margin-top:4px;">Catatan: {{ $bast->notes }}</div>
    @endif

    <table class="sig-grid">
        <tr>
            <td>
                <div class="muted">PIHAK PERTAMA</div>
                <div><strong>{{ $bast->first_party_company }}</strong></div>
                @if ($bast->first_party_signature)
                    @if (extension_loaded('gd'))
                        <img src="{{ $bast->first_party_signature }}" alt="TTD 1">
                    @else
                        <div style="font-style:italic;color:#71717a;font-size:10px;padding:14px 0;">(Ditandatangani secara digital)</div>
                    @endif
                @else
                    <div style="height:64px;"></div>
                @endif
                <div><strong>{{ $bast->first_party_name }}</strong></div>
                <div class="muted">{{ $bast->first_party_position }}</div>
            </td>
            <td>
                <div class="muted">PIHAK KEDUA</div>
                <div><strong>{{ $bast->second_party_company }}</strong></div>
                @if ($bast->second_party_signature)
                    @if (extension_loaded('gd'))
                        <img src="{{ $bast->second_party_signature }}" alt="TTD 2">
                    @else
                        <div style="font-style:italic;color:#71717a;font-size:10px;padding:14px 0;">(Ditandatangani secara digital)</div>
                    @endif
                @else
                    <div style="height:64px;"></div>
                @endif
                <div><strong>{{ $bast->second_party_name }}</strong></div>
                <div class="muted">{{ $bast->second_party_position }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen Berita Acara Serah Terima (BAST) Resmi — Teras Buzzer.
    </div>
</body>
</html>
