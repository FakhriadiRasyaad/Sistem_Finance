@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <!-- Income Card -->
    <div class="stat-card" style="--stat-color:#10b981; --stat-bg:rgba(16,185,129,.1)">
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Pemasukan Bulan Ini</div>
            <div class="stat-value" style="color:#10b981">Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>

    <!-- Expense Card -->
    <div class="stat-card" style="--stat-color:#ef4444; --stat-bg:rgba(239,68,68,.1)">
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Pengeluaran Bulan Ini</div>
            <div class="stat-value" style="color:#ef4444">Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>

    <!-- Net Income -->
    <div class="stat-card" style="--stat-color:{{ $netIncome >= 0 ? '#6366f1' : '#f59e0b' }}; --stat-bg:{{ $netIncome >= 0 ? 'rgba(99,102,241,.1)' : 'rgba(245,158,11,.1)' }}">
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Laba Bersih</div>
            <div class="stat-value" style="color:{{ $netIncome >= 0 ? '#6366f1' : '#f59e0b' }}">
             {{ $netIncome >= 0 ? '' : '-' }} Rp {{ number_format(abs($netIncome), 0, ',', '.') }}
</div>
            <div class="stat-sub">{{ $netIncome >= 0 ? '▲ Surplus' : '▼ Defisit' }}</div>
        </div>
    </div>

    <!-- Invoice Stats -->
    <div class="stat-card" style="--stat-color:#06b6d4; --stat-bg:rgba(6,182,212,.1)">
        <div class="stat-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Invoice Tahun Ini</div>
            <div class="stat-value" style="color:#06b6d4">{{ $invoiceStats['total'] }}</div>
            <div class="stat-sub">{{ $invoiceStats['paid'] }} lunas · {{ $invoiceStats['overdue'] }} jatuh tempo</div>
        </div>
    </div>
</div>

<!-- Chart + Recent Invoice -->
<div class="grid-2" style="margin-bottom: 24px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Grafik Keuangan {{ $year }}</div>
            <form method="GET" style="display:flex; gap:8px;">
                <select name="year" onchange="this.form.submit()" class="form-control" style="width:auto; padding:6px 10px;">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
        <div class="card-body">
            <div class="chart-wrapper">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Invoice Terbaru</div>
            <a href="{{ route('invoices.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="table-container">
            <table class="table">
                <thead><tr>
                    <th>No. Invoice</th>
                    <th>Klien</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr></thead>
                <tbody>
                    @forelse($recentInvoices as $inv)
                    <tr>
                        <td><a href="{{ route('invoices.show', $inv) }}" style="color:var(--primary); text-decoration:none; font-weight:500;">{{ $inv->invoice_number }}</a></td>
                        <td>{{ $inv->client->name }}</td>
                        <td class="font-semibold">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $inv->status_badge }}">{{ $inv->status_label }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted" style="text-align:center; padding:24px;">Belum ada invoice</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Transaksi Terbaru</div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="btn btn-success btn-sm">+ Pemasukan</a>
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="btn btn-danger btn-sm">+ Pengeluaran</a>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
    </div>
    <div class="table-container">
        <table class="table">
            <thead><tr>
                <th>Tanggal</th>
                <th>Ref</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Metode</th>
                <th>Jumlah</th>
            </tr></thead>
            <tbody>
                @forelse($recentTransactions as $trx)
                <tr>
                    <td class="text-muted">{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td><code style="font-size:12px; background:var(--bg); padding:2px 6px; border-radius:4px;">{{ $trx->reference_no }}</code></td>
                    <td>{{ $trx->description }}</td>
                    <td>
                        @if($trx->category)
                            <span style="display:inline-flex; align-items:center; gap:4px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:{{ $trx->category->color }};display:inline-block;"></span>
                                {{ $trx->category->name }}
                            </span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td class="text-muted">{{ $trx->payment_method }}</td>
                    <td class="font-semibold {{ $trx->type === 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-muted" style="text-align:center; padding:24px;">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('financeChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartData['labels']),
        datasets: [
            {
                label: 'Pemasukan',
                data: @json($chartData['income']),
                backgroundColor: 'rgba(16,185,129,.85)',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Pengeluaran',
                data: @json($chartData['expense']),
                backgroundColor: 'rgba(239,68,68,.85)',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top', labels: { font: { family: 'Inter', size: 12 }, boxWidth: 12 } },
            tooltip: {
                callbacks: {
                    label(ctx) {
                        return ` Rp ${ctx.raw.toLocaleString('id-ID')}`;
                    }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback(v) { return 'Rp ' + (v/1000000).toFixed(0) + 'jt'; },
                    font: { size: 11 }
                },
                grid: { color: 'rgba(0,0,0,.05)' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
