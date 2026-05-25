<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; background: #f8fafc; }
        .page { max-width: 800px; margin: 0 auto; background: white; padding: 40px; }

        /* Header */
        .inv-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .company-name { font-size: 26px; font-weight: 800; color: #6366f1; letter-spacing: -0.5px; }
        .company-sub  { font-size: 12px; color: #64748b; margin-top: 2px; }
        .inv-badge { background: #6366f1; color: white; padding: 8px 20px; border-radius: 8px; text-align: center; }
        .inv-badge-label { font-size: 11px; font-weight: 600; letter-spacing: 1px; opacity: .85; }
        .inv-badge-number{ font-size: 16px; font-weight: 800; margin-top: 2px; }

        /* Status bar */
        .status-bar { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 20px; margin-bottom: 30px; display: flex; gap: 30px; }
        .status-item label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #94a3b8; display: block; margin-bottom: 4px; }
        .status-item span  { font-size: 14px; font-weight: 600; color: #1e293b; }

        /* Parties */
        .parties { display: flex; gap: 40px; margin-bottom: 30px; }
        .party { flex: 1; }
        .party-label  { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 8px; }
        .party-name   { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .party-detail { font-size: 12px; color: #64748b; line-height: 1.6; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead th {
            background: #0f172a; color: white;
            padding: 10px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .5px;
        }
        thead th:last-child { text-align: right; }
        tbody td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
        tbody td:last-child { text-align: right; font-weight: 600; }
        tbody tr:last-child td { border-bottom: 2px solid #e2e8f0; }
        tfoot td { padding: 8px 14px; font-size: 13px; }
        .total-row td { font-size: 15px; font-weight: 800; color: #6366f1; border-top: 2px solid #6366f1; padding-top: 12px; }

        /* Notes */
        .notes-section { display: flex; gap: 30px; margin-top: 20px; }
        .notes-box { flex: 1; }
        .notes-box label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; display: block; margin-bottom: 6px; }
        .notes-box p { font-size: 12px; color: #475569; line-height: 1.6; }

        /* Footer */
        .inv-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .inv-footer-left { font-size: 11px; color: #94a3b8; }
        .inv-footer-right { font-size: 11px; color: #94a3b8; }

        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .status-paid      { background: #d1fae5; color: #065f46; }
        .status-sent      { background: #cffafe; color: #164e63; }
        .status-draft     { background: #f1f5f9; color: #475569; }
        .status-overdue   { background: #fee2e2; color: #991b1b; }
        .status-cancelled { background: #fef3c7; color: #92400e; }

        /* Print */
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .page { box-shadow: none; margin: 0; padding: 20px; max-width: 100%; }
        }
    </style>
</head>
<body>
<div class="no-print" style="padding:16px 40px; background:#0f172a; display:flex; justify-content:space-between; align-items:center;">
    <span style="color:#94a3b8; font-family:Inter,sans-serif; font-size:14px;">Preview Invoice · {{ $invoice->invoice_number }}</span>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('invoices.pdf', $invoice) }}" style="background:#6366f1; color:white; text-decoration:none; padding:8px 16px; border-radius:8px; font-size:13px; font-family:Inter,sans-serif; display:inline-flex; align-items:center; gap:6px;">
            ⬇ Unduh PDF
        </a>
        <button onclick="window.print()" style="background:#10b981; color:white; border:none; padding:8px 16px; border-radius:8px; font-size:13px; font-family:Inter,sans-serif; cursor:pointer;">
            🖨 Cetak
        </button>
    </div>
</div>

<div class="page">
    <!-- Header -->
    <div class="inv-header">
        <div>
            <div class="company-name">SistemFinance</div>
            <div class="company-sub">Sistem Manajemen Keuangan</div>
        </div>
        <div class="inv-badge">
            <div class="inv-badge-label">INVOICE</div>
            <div class="inv-badge-number">{{ $invoice->invoice_number }}</div>
        </div>
    </div>

    <!-- Status Bar -->
    <div class="status-bar">
        <div class="status-item">
            <label>Status</label>
            <span class="status-badge status-{{ $invoice->status }}">{{ $invoice->status_label }}</span>
        </div>
        <div class="status-item">
            <label>Tanggal Invoice</label>
            <span>{{ $invoice->issue_date->format('d F Y') }}</span>
        </div>
        <div class="status-item">
            <label>Jatuh Tempo</label>
            <span>{{ $invoice->due_date->format('d F Y') }}</span>
        </div>
        <div class="status-item">
            <label>Total Tagihan</label>
            <span style="color:#6366f1;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Parties -->
    <div class="parties">
        <div class="party">
            <div class="party-label">Dari</div>
            <div class="party-name">{{ $invoice->user->name }}</div>
            <div class="party-detail">SistemFinance<br>{{ config('app.url') }}</div>
        </div>
        <div class="party">
            <div class="party-label">Kepada</div>
            <div class="party-name">{{ $invoice->client->name }}</div>
            <div class="party-detail">
                @if($invoice->client->company){{ $invoice->client->company }}<br>@endif
                @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                @if($invoice->client->city){{ $invoice->client->city }}<br>@endif
                @if($invoice->client->email){{ $invoice->client->email }}@endif
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>Deskripsi</th>
                <th style="width:80px; text-align:center;">Qty</th>
                <th style="width:80px; text-align:center;">Satuan</th>
                <th style="width:130px; text-align:right;">Harga Satuan</th>
                <th style="width:130px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $i => $item)
            <tr>
                <td style="color:#94a3b8;">{{ $i+1 }}</td>
                <td>{{ $item->description }}</td>
                <td style="text-align:center;">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                <td style="text-align:center; color:#64748b;">{{ $item->unit ?: '-' }}</td>
                <td style="text-align:right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="5" style="text-align:right; color:#64748b; padding-top:12px;">Subtotal</td><td>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td></tr>
            @if($invoice->tax_rate > 0)
            <tr><td colspan="5" style="text-align:right; color:#64748b;">PPN {{ $invoice->tax_rate }}%</td><td>Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</td></tr>
            @endif
            @if($invoice->discount > 0)
            <tr><td colspan="5" style="text-align:right; color:#64748b;">Diskon</td><td style="color:#ef4444;">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td></tr>
            @endif
            <tr class="total-row"><td colspan="5" style="text-align:right;">TOTAL TAGIHAN</td><td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>

    @if($invoice->notes || $invoice->terms)
    <div class="notes-section">
        @if($invoice->notes)
        <div class="notes-box">
            <label>Catatan</label>
            <p>{{ $invoice->notes }}</p>
        </div>
        @endif
        @if($invoice->terms)
        <div class="notes-box">
            <label>Syarat & Ketentuan</label>
            <p>{{ $invoice->terms }}</p>
        </div>
        @endif
    </div>
    @endif

    <div class="inv-footer">
        <div class="inv-footer-left">Dicetak: {{ now()->format('d F Y, H:i') }}</div>
        <div class="inv-footer-right">Dokumen ini dibuat oleh SistemFinance</div>
    </div>
</div>
</body>
</html>
