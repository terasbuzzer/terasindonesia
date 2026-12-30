<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; margin: 0; padding: 24px; }
        .header { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 14px; margin-bottom: 20px; }
        .header td { vertical-align: top; }
        .logo-box { display: inline-block; background: #0f172a; color: #4cc9f0; font-weight: bold; font-size: 14px; padding: 8px 12px; border-radius: 6px; margin-bottom: 6px; }
        .company-name { font-size: 16px; font-weight: bold; color: #0f172a; }
        .muted { color: #64748b; font-size: 10px; }
        .doc-title { font-size: 22px; font-weight: bold; color: #0f172a; text-align: right; }
        .status-pill { display: inline-block; padding: 3px 10px; background: #e2e8f0; color: #0f172a; font-weight: bold; font-size: 10px; border-radius: 12px; margin-top: 4px; }
        .meta-table { width: 100%; margin-bottom: 18px; }
        .meta-box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 6px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .items-table th { background: #0f172a; color: #ffffff; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; }
        .items-table td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; }
        .right { text-align: right; }
        .summary-table { width: 280px; margin-left: auto; border-collapse: collapse; }
        .summary-table td { padding: 4px 6px; }
        .summary-table .grand td { border-top: 2px solid #0f172a; font-weight: bold; font-size: 13px; padding-top: 8px; }
        .sig-box { margin-top: 28px; width: 240px; margin-left: auto; text-align: center; }
        .sig-box img { max-height: 70px; margin: 6px auto; }
        .footer { margin-top: 32px; border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="55%">
                @if (extension_loaded('gd'))
                    <img src="{{ public_path('images/logo.png') }}" alt="Teras Buzzer Indonesia" style="width:44px;height:44px;object-fit:contain;">
                @else
                    <div class="logo-box">TB</div>
                @endif
                <div class="company-name">Teras Buzzer</div>
                <div class="muted">Digital Amplification &amp; Social Media Agency</div>
                <div class="muted">WhatsApp: 0821-1968-8015 · Indonesia</div>
            </td>
            <td width="45%" class="right">
                <div class="doc-title">INVOICE</div>
                <div><strong>{{ $invoice->invoice_number }}</strong></div>
                <div class="muted">Tanggal Terbit: {{ $invoice->issue_date->format('d M Y') }}</div>
                <div class="muted">Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}</div>
                <div class="status-pill">{{ strtoupper($invoice->statusLabel()) }}</div>
            </td>
        </tr>
    </table>

    <table class="meta-table" cellspacing="8">
        <tr>
            <td width="50%" class="meta-box" valign="top">
                <div class="muted">DITAGIHKAN KEPADA:</div>
                <div><strong>{{ $invoice->client->company_name }}</strong></div>
                <div>PIC: {{ $invoice->client->pic_name }}</div>
                <div class="muted">{{ $invoice->client->phone }} {{ $invoice->client->email ? '· ' . $invoice->client->email : '' }}</div>
                <div class="muted">{{ $invoice->client->address }}</div>
            </td>
            <td width="50%" class="meta-box" valign="top">
                <div class="muted">PROYEK / KETERANGAN:</div>
                <div><strong>{{ $invoice->project ? $invoice->project->code . ' — ' . $invoice->project->name : 'Layanan Digital Campaign' }}</strong></div>
                @if ($invoice->notes)
                    <div class="muted" style="margin-top:6px;">{{ $invoice->notes }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th width="46%">Deskripsi Item</th>
                <th width="14%">Qty</th>
                <th width="20%" class="right">Harga Satuan</th>
                <th width="20%" class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit }}</td>
                    <td class="right">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="right"><strong>Rp{{ number_format($item->total, 0, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td class="muted">Subtotal</td>
            <td class="right">Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="muted">Diskon</td>
            <td class="right">- Rp{{ number_format($invoice->discount_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="muted">Pajak ({{ $invoice->tax_rate }}%)</td>
            <td class="right">Rp{{ number_format($invoice->tax_amount, 0, ',', '.') }}</td>
        </tr>
        <tr class="grand">
            <td>Total Tagihan</td>
            <td class="right">Rp{{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="muted">Terbayar</td>
            <td class="right">Rp{{ number_format($invoice->paid_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Sisa Tagihan</strong></td>
            <td class="right"><strong>Rp{{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    @if ($invoice->terms)
        <div style="margin-top: 18px;">
            <div class="muted"><strong>Syarat &amp; Ketentuan Pembayaran:</strong></div>
            <div class="muted">{{ $invoice->terms }}</div>
        </div>
    @endif

    <div class="sig-box">
        <div class="muted">Hormat Kami,</div>
        <div><strong>Teras Buzzer</strong></div>
        @if ($invoice->signature_data)
            @if (extension_loaded('gd'))
                <img src="{{ $invoice->signature_data }}" alt="Signature">
            @else
                <div style="font-style:italic;color:#71717a;font-size:10px;padding:14px 0;">(Ditandatangani secara digital)</div>
            @endif
            <div><strong>{{ $invoice->signed_by }}</strong></div>
        @else
            <div style="height:55px;"></div>
            <div>_______________________</div>
        @endif
    </div>

    <div class="footer">
        Dokumen ini diterbitkan secara resmi oleh Sistem Manajemen Invoice &amp; BAST Teras Buzzer.
    </div>
</body>
</html>
