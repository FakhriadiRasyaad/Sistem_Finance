<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Keuangan {{ $startDate }} - {{ $endDate }}</title>
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1e293b; }
.page { padding:30px; }
.header { display:table; width:100%; margin-bottom:20px; border-bottom:3px solid #6366f1; padding-bottom:14px; }
.header-left  { display:table-cell; vertical-align:middle; }
.header-right { display:table-cell; vertical-align:middle; text-align:right; }
.company     { font-size:20px; font-weight:bold; color:#6366f1; }
.report-title{ font-size:14px; font-weight:bold; color:#0f172a; margin-top:4px; }
.period      { font-size:11px; color:#64748b; }
.summary { display:table; width:100%; margin-bottom:20px; }
.summary-box { display:table-cell; width:33%; border:1px solid #e2e8f0; padding:12px; text-align:center; }
.summary-box + .summary-box { border-left:none; }
.summary-label { font-size:9px; color:#94a3b8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px; }
.summary-value { font-size:14px; font-weight:bold; }
.section-title { font-size:12px; font-weight:bold; margin-bottom:8px; padding:6px 10px; border-radius:6px; }
.section-income  { background:#d1fae5; color:#065f46; }
.section-expense { background:#fee2e2; color:#991b1b; }
.section-journal { background:#ede9fe; color:#4c1d95; }
table { width:100%; border-collapse:collapse; margin-bottom:16px; font-size:10px; }
thead th { background:#0f172a; color:white; padding:6px 8px; text-align:left; font-size:9px; }
tbody td { padding:6px 8px; border-bottom:1px solid #f1f5f9; }
tfoot td { padding:8px 8px; font-weight:bold; border-top:2px solid #e2e8f0; }
.text-right { text-align:right; }
.green { color:#065f46; }
.red   { color:#991b1b; }
.footer { margin-top:20px; padding-top:10px; border-top:1px solid #e2e8f0; font-size:9px; color:#94a3b8; display:table; width:100%; }
.footer-left  { display:table-cell; }
.footer-right { display:table-cell; text-align:right; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div class="header-left">
            <div class="company">SistemFinance</div>
            <div class="report-title">Laporan Keuangan</div>
        </div>
        <div class="header-right">
            <div class="period">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</div>
            <div class="period">s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</div>
        </div>
    </div>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-box" style="border-color:#10b981;">
            <div class="summary-label">Total Pemasukan</div>
            <div class="summary-value" style="color:#10b981;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box" style="border-color:#ef4444;">
            <div class="summary-label">Total Pengeluaran</div>
            <div class="summary-value" style="color:#ef4444;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box" style="border-color:{{ $netProfit >= 0 ? '#6366f1' : '#f59e0b' }};">
            <div class="summary-label">{{ $netProfit >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</div>
            <div class="summary-value" style="color:{{ $netProfit >= 0 ? '#6366f1' : '#f59e0b' }};">
                {{ $netProfit < 0 ? '(' : '' }}Rp {{ number_format(abs($netProfit), 0, ',', '.') }}{{ $netProfit < 0 ? ')' : '' }}
            </div>
        </div>
    </div>

    <!-- Income by Category -->
    @if($incomeByCategory->count() > 0)
    <div class="section-title section-income">Pemasukan per Kategori</div>
    <table>
        <thead><tr><th>Kategori</th><th class="text-right">Jumlah</th></tr></thead>
        <tbody>
            @foreach($incomeByCategory as $cat => $amount)
            <tr><td>{{ $cat }}</td><td class="text-right green">Rp {{ number_format($amount, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
        <tfoot><tr><td><strong>Total Pemasukan</strong></td><td class="text-right green">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td></tr></tfoot>
    </table>
    @endif

    <!-- Expense by Category -->
    @if($expenseByCategory->count() > 0)
    <div class="section-title section-expense">Pengeluaran per Kategori</div>
    <table>
        <thead><tr><th>Kategori</th><th class="text-right">Jumlah</th></tr></thead>
        <tbody>
            @foreach($expenseByCategory as $cat => $amount)
            <tr><td>{{ $cat }}</td><td class="text-right red">Rp {{ number_format($amount, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
        <tfoot><tr><td><strong>Total Pengeluaran</strong></td><td class="text-right red">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td></tr></tfoot>
    </table>
    @endif

    <!-- Journal -->
    @if($transactions->count() > 0)
    <div class="section-title section-journal">Jurnal Umum</div>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Ref</th><th>Keterangan</th><th>Kategori</th><th class="text-right">Debit</th><th class="text-right">Kredit</th></tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                <td>{{ $trx->reference_no }}</td>
                <td>{{ $trx->description }}</td>
                <td>{{ $trx->category?->name ?? '—' }}</td>
                <td class="text-right green">{{ $trx->type==='income' ? 'Rp '.number_format($trx->amount,0,',','.') : '' }}</td>
                <td class="text-right red">{{ $trx->type==='expense' ? 'Rp '.number_format($trx->amount,0,',','.') : '' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4"><strong>SALDO {{ $netProfit >= 0 ? 'LABA' : 'RUGI' }}</strong></td>
                <td colspan="2" class="text-right" style="color:{{ $netProfit >= 0 ? '#065f46':'#991b1b' }};">
                    {{ $netProfit < 0 ? '(' : '' }}Rp {{ number_format(abs($netProfit), 0, ',', '.') }}{{ $netProfit < 0 ? ')' : '' }}
                </td>
            </tr>
        </tfoot>
    </table>
    @endif

    <div class="footer">
        <div class="footer-left">Dicetak: {{ now()->format('d F Y, H:i') }}</div>
        <div class="footer-right">SistemFinance — Laporan Keuangan</div>
    </div>
</div>
</body>
</html>
