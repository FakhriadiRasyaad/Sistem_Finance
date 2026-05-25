@extends('layouts.app')
@section('title', 'Detail Klien ' . $client->name)
@section('page-title', 'Detail Klien')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">{{ $client->name }}</div>
        <div class="page-header-sub">{{ $client->company ?: 'Klien Perorangan' }}</div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('clients.index') }}" class="btn btn-outline">Kembali</a>
    </div>
</div>

<div class="grid-2" style="align-items:start;">
    <div class="card">
        <div class="card-header"><div class="card-title">Informasi Klien</div></div>
        <div class="card-body">
            <table style="width:100%; font-size:14px;">
                <tr><td class="text-muted" style="padding:6px 0; width:40%;">Nama</td><td style="padding:6px 0; font-weight:600;">{{ $client->name }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Perusahaan</td><td style="padding:6px 0;">{{ $client->company ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Email</td><td style="padding:6px 0;">{{ $client->email ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Telepon</td><td style="padding:6px 0;">{{ $client->phone ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Alamat</td><td style="padding:6px 0;">{{ $client->address ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Kota</td><td style="padding:6px 0;">{{ $client->city ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">NPWP</td><td style="padding:6px 0;">{{ $client->npwp ?: '—' }}</td></tr>
                <tr><td class="text-muted" style="padding:6px 0;">Status</td><td style="padding:6px 0;"><span class="badge {{ $client->is_active ? 'badge-success':'badge-secondary' }}">{{ $client->is_active ? 'Aktif':'Nonaktif' }}</span></td></tr>
            </table>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
            <div class="stat-card" style="--stat-color:#6366f1; --stat-bg:rgba(99,102,241,.1)">
                <div class="stat-info">
                    <div class="stat-label">Total Invoice</div>
                    <div class="stat-value">{{ $totalInvoices }}</div>
                </div>
            </div>
            <div class="stat-card" style="--stat-color:#10b981; --stat-bg:rgba(16,185,129,.1)">
                <div class="stat-info">
                    <div class="stat-label">Invoice Lunas</div>
                    <div class="stat-value">{{ $paidInvoices }}</div>
                </div>
            </div>
            <div class="stat-card" style="--stat-color:#06b6d4; --stat-bg:rgba(6,182,212,.1)">
                <div class="stat-info">
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value" style="font-size:14px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Invoice</div>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm">Buat Invoice</a>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead><tr><th>No. Invoice</th><th>Total</th><th>Status</th><th>Tgl</th></tr></thead>
                    <tbody>
                        @forelse($client->invoices as $inv)
                        <tr>
                            <td><a href="{{ route('invoices.show', $inv) }}" style="color:var(--primary); text-decoration:none; font-weight:500;">{{ $inv->invoice_number }}</a></td>
                            <td class="font-semibold">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                            <td><span class="badge badge-{{ $inv->status_badge }}">{{ $inv->status_label }}</span></td>
                            <td class="text-muted">{{ $inv->issue_date->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-muted" style="text-align:center; padding:20px;">Belum ada invoice</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
