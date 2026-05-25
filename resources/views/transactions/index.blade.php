@extends('layouts.app')
@section('title', 'Transaksi')
@section('page-title', 'Transaksi Keuangan')

@section('content')
<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:20px;">
    <div class="stat-card" style="--stat-color:#10b981; --stat-bg:rgba(16,185,129,.1)">
        <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg></div>
        <div class="stat-info">
            <div class="stat-label">Pemasukan Bulan Ini</div>
            <div class="stat-value" style="color:#10b981; font-size:18px;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#ef4444; --stat-bg:rgba(239,68,68,.1)">
        <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/></svg></div>
        <div class="stat-info">
            <div class="stat-label">Pengeluaran Bulan Ini</div>
            <div class="stat-value" style="color:#ef4444; font-size:18px;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#6366f1; --stat-bg:rgba(99,102,241,.1)">
        <div class="stat-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div class="stat-info">
            <div class="stat-label">Saldo Bersih</div>
          <div class="stat-value" style="color:{{ $totalIncome - $totalExpense >= 0 ? '#10b981' : '#ef4444' }}; font-size:18px;">
    {{ $totalIncome - $totalExpense >= 0 ? '' : '-' }} Rp {{ number_format(abs($totalIncome - $totalExpense), 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="page-header">
    <div>
        <div class="page-header-title">Daftar Transaksi</div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('transactions.create', ['type'=>'income']) }}" class="btn btn-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Pemasukan
        </a>
        <a href="{{ route('transactions.create', ['type'=>'expense']) }}" class="btn btn-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Pengeluaran
        </a>
    </div>
</div>

<form method="GET" class="filter-bar">
    <div class="form-group">
        <label class="form-label">Cari</label>
        <input type="text" name="search" class="form-control" placeholder="Keterangan / No. Ref..." value="{{ request('search') }}">
    </div>
    <div class="form-group">
        <label class="form-label">Tipe</label>
        <select name="type" class="form-control">
            <option value="">Semua</option>
            <option value="income"  {{ request('type')=='income'  ? 'selected':'' }}>Pemasukan</option>
            <option value="expense" {{ request('type')=='expense' ? 'selected':'' }}>Pengeluaran</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-control">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
    </div>
    <div class="form-group">
        <label class="form-label">Sampai</label>
        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end; gap:8px;">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead><tr>
                <th>Tanggal</th>
                <th>No. Ref</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Metode</th>
                <th>Tipe</th>
                <th style="text-align:right;">Jumlah</th>
                <th>Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td class="text-muted">{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td><code style="font-size:11px; background:var(--bg); padding:2px 6px; border-radius:4px;">{{ $trx->reference_no }}</code></td>
                    <td>
                        <div class="font-semibold">{{ $trx->description }}</div>
                        @if($trx->notes)<div class="text-muted" style="font-size:12px;">{{ Str::limit($trx->notes, 50) }}</div>@endif
                    </td>
                    <td>
                        @if($trx->category)
                            <span style="display:inline-flex; align-items:center; gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:{{ $trx->category->color }};flex-shrink:0;"></span>
                                {{ $trx->category->name }}
                            </span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td class="text-muted">{{ ucfirst($trx->payment_method) }}</td>
                    <td>
                        <span class="badge {{ $trx->type === 'income' ? 'badge-success' : 'badge-danger' }}">
                            {{ $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </span>
                    </td>
                    <td style="text-align:right;" class="font-bold {{ $trx->type === 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <a href="{{ route('transactions.edit', $trx) }}" class="btn btn-warning btn-icon" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('transactions.destroy', $trx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8">
                    <div class="empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                        <h3>Belum ada transaksi</h3>
                        <p>Tambahkan transaksi pemasukan atau pengeluaran</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="pagination-wrapper">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
