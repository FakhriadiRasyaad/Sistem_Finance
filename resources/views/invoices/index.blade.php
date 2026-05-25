@extends('layouts.app')
@section('title', 'Daftar Invoice')
@section('page-title', 'Invoice')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Daftar Invoice</div>
        <div class="page-header-sub">Kelola semua invoice pelanggan Anda</div>
    </div>
    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Invoice
    </a>
</div>

<!-- Filter -->
<form method="GET" class="filter-bar">
    <div class="form-group">
        <label class="form-label">Cari</label>
        <input type="text" name="search" class="form-control" placeholder="Nomor invoice / nama klien..." value="{{ request('search') }}">
    </div>
    <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="draft"     {{ request('status')=='draft'     ? 'selected':'' }}>Draft</option>
            <option value="sent"      {{ request('status')=='sent'      ? 'selected':'' }}>Terkirim</option>
            <option value="paid"      {{ request('status')=='paid'      ? 'selected':'' }}>Lunas</option>
            <option value="overdue"   {{ request('status')=='overdue'   ? 'selected':'' }}>Jatuh Tempo</option>
            <option value="cancelled" {{ request('status')=='cancelled' ? 'selected':'' }}>Dibatalkan</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Klien</label>
        <select name="client_id" class="form-control">
            <option value="">Semua Klien</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ request('client_id')==$client->id ? 'selected':'' }}>{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end; gap:8px;">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead><tr>
                <th>No. Invoice</th>
                <th>Klien</th>
                <th>Tanggal</th>
                <th>Jatuh Tempo</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>
                        <a href="{{ route('invoices.show', $invoice) }}" style="color:var(--primary); text-decoration:none; font-weight:600;">
                            {{ $invoice->invoice_number }}
                        </a>
                    </td>
                    <td>
                        <div class="font-semibold">{{ $invoice->client->name ?? '(Client dihapus)' }}</div>
                        @if($invoice->client?->company)
                        <div class="text-muted" style="font-size:12px;">{{ $invoice->client->company }}</div>
                        @endif
                    </td>
                    <td class="text-muted">{{ $invoice->issue_date->format('d M Y') }}</td>
                    <td class="{{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-danger font-semibold' : 'text-muted' }}">
                        {{ $invoice->due_date->format('d M Y') }}
                    </td>
                    <td class="font-bold">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $invoice->status_badge }}">{{ $invoice->status_label }}</span></td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline btn-icon" title="Detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-outline btn-icon" title="Cetak">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            </a>
                            <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-outline btn-icon" title="Unduh PDF">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            </a>
                            @if($invoice->status !== 'paid')
                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-icon" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            @endif
                            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Hapus invoice ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <h3>Belum ada invoice</h3>
                        <p>Buat invoice pertama Anda</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="pagination-wrapper">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection