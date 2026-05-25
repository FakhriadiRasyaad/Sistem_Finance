@extends('layouts.app')
@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Laporan Keuangan</div>
        <div class="page-header-sub">{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</div>
    </div>
    <a href="{{ route('reports.export-pdf', request()->query()) }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh PDF
    </a>
</div>

<!-- Date Filter -->
<form method="GET" class="filter-bar">
    <div class="form-group">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
    </div>
    <div class="form-group">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end; gap:8px;">
        <button type="submit" class="btn btn-primary">Terapkan</button>
        <!-- Quick filters -->
        <a href="{{ route('reports.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" class="btn btn-outline btn-sm">Bulan Ini</a>
        <a href="{{ route('reports.index', ['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->endOfYear()->format('Y-m-d')]) }}" class="btn btn-outline btn-sm">Tahun Ini</a>
    </div>
</form>

<!-- Summary Cards -->
<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card" style="--stat-color:#10b981; --stat-bg:rgba(16,185,129,.1)">
        <div class="stat-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Pemasukan</div>
            <div class="stat-value" style="color:#10b981;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#ef4444; --stat-bg:rgba(239,68,68,.1)">
        <div class="stat-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Pengeluaran</div>
            <div class="stat-value" style="color:#ef4444;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:{{ $netProfit >= 0 ? '#6366f1' : '#f59e0b' }}; --stat-bg:{{ $netProfit >= 0 ? 'rgba(99,102,241,.1)' : 'rgba(245,158,11,.1)' }}">
        <div class="stat-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">{{ $netProfit >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</div>
            <div class="stat-value" style="color:{{ $netProfit >= 0 ? '#6366f1' : '#f59e0b' }};">
                {{ $netProfit < 0 ? '(' : '' }}Rp {{ number_format(abs($netProfit), 0, ',', '.') }}{{ $netProfit < 0 ? ')' : '' }}
            </div>
        </div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px; align-items:start;">
    <!-- Income by Category -->
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="color:#10b981;">Pemasukan per Kategori</div>
        </div>
        <div class="card-body">
            @if($incomeByCategory->count() > 0)
            <div class="chart-wrapper" style="height:220px; margin-bottom:16px;">
                <canvas id="incomeChart"></canvas>
            </div>
            @endif
            @foreach($incomeByCategory as $category => $amount)
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                    <span>{{ $category }}</span>
                </div>
                <span class="font-semibold text-success">Rp {{ number_format($amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
            @if($incomeByCategory->isEmpty())
            <div class="empty-state" style="padding:30px 0;"><p>Tidak ada data pemasukan</p></div>
            @endif
        </div>
        <div style="padding:12px 20px; border-top:2px solid #10b981; background:rgba(16,185,129,.05); display:flex; justify-content:space-between;">
            <span class="font-bold">Total Pemasukan</span>
            <span class="font-bold text-success" style="font-size:15px;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Expense by Category -->
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="color:#ef4444;">Pengeluaran per Kategori</div>
        </div>
        <div class="card-body">
            @if($expenseByCategory->count() > 0)
            <div class="chart-wrapper" style="height:220px; margin-bottom:16px;">
                <canvas id="expenseChart"></canvas>
            </div>
            @endif
            @foreach($expenseByCategory as $category => $amount)
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="width:8px;height:8px;border-radius:50%;background:#ef4444;display:inline-block;"></span>
                    <span>{{ $category }}</span>
                </div>
                <span class="font-semibold text-danger">Rp {{ number_format($amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
            @if($expenseByCategory->isEmpty())
            <div class="empty-state" style="padding:30px 0;"><p>Tidak ada data pengeluaran</p></div>
            @endif
        </div>
        <div style="padding:12px 20px; border-top:2px solid #ef4444; background:rgba(239,68,68,.05); display:flex; justify-content:space-between;">
            <span class="font-bold">Total Pengeluaran</span>
            <span class="font-bold text-danger" style="font-size:15px;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<!-- Jurnal Umum / Transaction Detail -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Jurnal Umum / Buku Transaksi</div>
        <span class="badge badge-secondary">{{ $transactions->count() }} transaksi</span>
    </div>
    <div class="table-container">
        <table class="table">
            <thead><tr>
                <th>Tanggal</th>
                <th>Ref</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Debit (Masuk)</th>
                <th>Kredit (Keluar)</th>
            </tr></thead>
            <tbody>
                @php $runningBalance = 0; @endphp
                @forelse($transactions as $trx)
                @php
                    if ($trx->type === 'income') $runningBalance += $trx->amount;
                    else $runningBalance -= $trx->amount;
                @endphp
                <tr>
                    <td class="text-muted">{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td><code style="font-size:11px;">{{ $trx->reference_no }}</code></td>
                    <td>{{ $trx->description }}</td>
                    <td>{{ $trx->category?->name ?? '—' }}</td>
                    <td class="text-success font-semibold">
                        {{ $trx->type === 'income' ? 'Rp ' . number_format($trx->amount, 0, ',', '.') : '—' }}
                    </td>
                    <td class="text-danger font-semibold">
                        {{ $trx->type === 'expense' ? 'Rp ' . number_format($trx->amount, 0, ',', '.') : '—' }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="empty-state" style="padding:30px;"><p>Tidak ada transaksi dalam periode ini</p></div>
                </td></tr>
                @endforelse
            </tbody>
            @if($transactions->count() > 0)
            <tfoot>
                <tr style="background:var(--surface-2);">
                    <td colspan="4" class="font-bold" style="padding:12px 14px;">SALDO BERSIH</td>
                    <td colspan="2" style="padding:12px 14px;" class="font-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $netProfit < 0 ? '(' : '' }}Rp {{ number_format(abs($netProfit), 0, ',', '.') }}{{ $netProfit < 0 ? ')' : '' }}
                        ({{ $netProfit >= 0 ? 'LABA' : 'RUGI' }})
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if($incomeByCategory->count() > 0)
new Chart(document.getElementById('incomeChart'), {
    type: 'doughnut',
    data: {
        labels: @json($incomeByCategory->keys()),
        datasets: [{
            data: @json($incomeByCategory->values()),
            backgroundColor: ['#10b981','#34d399','#6ee7b7','#a7f3d0','#06b6d4','#67e8f9','#8b5cf6','#a78bfa'],
            borderWidth: 2, borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } },
            tooltip: { callbacks: { label(c) { return ` Rp ${c.raw.toLocaleString('id-ID')}`; } } }
        }
    }
});
@endif

@if($expenseByCategory->count() > 0)
new Chart(document.getElementById('expenseChart'), {
    type: 'doughnut',
    data: {
        labels: @json($expenseByCategory->keys()),
        datasets: [{
            data: @json($expenseByCategory->values()),
            backgroundColor: ['#ef4444','#f87171','#fca5a5','#f97316','#fb923c','#eab308','#fbbf24','#84cc16'],
            borderWidth: 2, borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } },
            tooltip: { callbacks: { label(c) { return ` Rp ${c.raw.toLocaleString('id-ID')}`; } } }
        }
    }
});
@endif
</script>
@endpush
