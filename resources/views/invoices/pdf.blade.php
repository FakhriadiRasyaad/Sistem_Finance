<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice {{ $invoice->invoice_number }}</title>
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family: DejaVu Sans, sans-serif; font-size:12px; color:#1e293b; }
.page { padding:30px; }
.inv-header { display:table; width:100%; margin-bottom:30px; }
.inv-header-left  { display:table-cell; width:60%; }
.inv-header-right { display:table-cell; width:40%; text-align:right; vertical-align:top; }
.company-name { font-size:22px; font-weight:bold; color:#6366f1; }
.inv-number   { font-size:18px; font-weight:bold; color:#6366f1; }
.inv-label    { font-size:10px; color:#94a3b8; letter-spacing:1px; text-transform:uppercase; }
.divider { border:none; border-top:2px solid #e2e8f0; margin:16px 0; }
.parties { display:table; width:100%; margin-bottom:20px; }
.party { display:table-cell; width:50%; vertical-align:top; padding-right:20px; }
.party-label { font-size:10px; font-weight:bold; text-transform:uppercase; color:#94a3b8; letter-spacing:1px; margin-bottom:4px; }
.party-name  { font-size:13px; font-weight:bold; }
.party-text  { font-size:11px; color:#64748b; line-height:1.6; }
table { width:100%; border-collapse:collapse; margin-bottom:16px; }
thead th { background:#0f172a; color:white; padding:8px 10px; font-size:10px; text-align:left; }
thead th.right { text-align:right; }
tbody td { padding:8px 10px; border-bottom:1px solid #f1f5f9; font-size:11px; }
tbody td.right { text-align:right; font-weight:bold; }
tfoot td { padding:6px 10px; font-size:11px; }
.total-row td { font-size:14px; font-weight:bold; color:#6366f1; border-top:2px solid #6366f1; padding-top:8px; }
.status-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:10px; font-weight:bold; }
.status-paid    { background:#d1fae5; color:#065f46; }
.status-sent    { background:#cffafe; color:#164e63; }
.status-draft   { background:#f1f5f9; color:#475569; }
.status-overdue { background:#fee2e2; color:#991b1b; }
.notes-section  { display:table; width:100%; margin-top:16px; }
.notes-box { display:table-cell; width:50%; vertical-align:top; padding-right:20px; }
.notes-label { font-size:10px; font-weight:bold; text-transform:uppercase; color:#94a3b8; margin-bottom:4px; letter-spacing:1px; }
.notes-text  { font-size:11px; color:#475569; line-height:1.6; }
.footer { margin-top:30px; padding-top:12px; border-top:1px solid #e2e8f0; font-size:10px; color:#94a3b8; display:table; width:100%; }
.footer-left  { display:table-cell; }
.footer-right { display:table-cell; text-align:right; }
</style>
</head>
<body>
<div class="page">
    <div class="inv-header">
        <div class="inv-header-left">
            <div class="company-name">SistemFinance</div>
            <div style="font-size:11px; color:#64748b; margin-top:2px;">Sistem Manajemen Keuangan</div>
        </div>
        <div class="inv-header-right">
            <div class="inv-label">Invoice</div>
            <div class="inv-number">{{ $invoice->invoice_number }}</div>
            <div style="margin-top:6px;">
                <span class="status-badge status-{{ $invoice->status }}">{{ $invoice->status_label }}</span>
            </div>
        </div>
    </div>
    <hr class="divider">

    <div class="parties">
        <div class="party">
            <div class="party-label">Dari</div>
            <div class="party-name">{{ $invoice->user->name }}</div>
            <div class="party-text">SistemFinance</div>
        </div>
        <div class="party">
            <div class="party-label">Kepada</div>
            <div class="party-name">{{ $invoice->client->name }}</div>
            <div class="party-text">
                @if($invoice->client->company){{ $invoice->client->company }}<br>@endif
                @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                @if($invoice->client->city){{ $invoice->client->city }}<br>@endif
                @if($invoice->client->email){{ $invoice->client->email }}@endif
            </div>
        </div>
    </div>

    <div style="display:table; width:100%; margin-bottom:20px;">
        <div style="display:table-cell;"><span style="color:#64748b;">Tanggal: </span><strong>{{ $invoice->issue_date->format('d F Y') }}</strong></div>
        <div style="display:table-cell;"><span style="color:#64748b;">Jatuh Tempo: </span><strong>{{ $invoice->due_date->format('d F Y') }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:30px;">#</th>
                <th>Deskripsi</th>
                <th style="width:60px; text-align:center;">Qty</th>
                <th style="width:60px; text-align:center;">Satuan</th>
                <th style="width:110px;" class="right">Harga</th>
                <th style="width:110px;" class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->description }}</td>
                <td style="text-align:center;">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                <td style="text-align:center; color:#64748b;">{{ $item->unit ?: '-' }}</td>
                <td class="right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="5" style="text-align:right; color:#64748b;">Subtotal</td><td style="text-align:right;">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td></tr>
            @if($invoice->tax_rate > 0)
            <tr><td colspan="5" style="text-align:right; color:#64748b;">PPN {{ $invoice->tax_rate }}%</td><td style="text-align:right;">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</td></tr>
            @endif
            @if($invoice->discount > 0)
            <tr><td colspan="5" style="text-align:right; color:#64748b;">Diskon</td><td style="text-align:right; color:#ef4444;">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td></tr>
            @endif
            <tr class="total-row">
                <td colspan="5" style="text-align:right;">TOTAL TAGIHAN</td>
                <td style="text-align:right;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->notes || $invoice->terms)
    <div class="notes-section">
        @if($invoice->notes)
        <div class="notes-box">
            <div class="notes-label">Catatan</div>
            <div class="notes-text">{{ $invoice->notes }}</div>
        </div>
        @endif
        @if($invoice->terms)
        <div class="notes-box">
            <div class="notes-label">Syarat & Ketentuan</div>
            <div class="notes-text">{{ $invoice->terms }}</div>
        </div>
        @endif
    </div>
    @endif

    <div class="footer">
        <div class="footer-left">Dicetak: {{ now()->format('d F Y, H:i') }}</div>
        <div class="footer-right">Dokumen ini dibuat oleh SistemFinance</div>
    </div>
</div>
</body>
</html>
