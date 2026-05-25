@extends('layouts.app')
@section('title', 'Klien')
@section('page-title', 'Manajemen Klien')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Daftar Klien</div>
        <div class="page-header-sub">{{ \App\Models\Client::count() }} klien terdaftar</div>
    </div>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Klien
    </a>
</div>

<form method="GET" class="filter-bar">
    <div class="form-group" style="flex:2;">
        <label class="form-label">Cari Klien</label>
        <input type="text" name="search" class="form-control" placeholder="Nama, email, perusahaan..." value="{{ request('search') }}">
    </div>
    <div class="form-group" style="display:flex; align-items:flex-end; gap:8px;">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('clients.index') }}" class="btn btn-outline">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead><tr>
                <th>Nama</th>
                <th>Perusahaan</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Kota</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td>
                        <div class="font-semibold">{{ $client->name }}</div>
                        @if($client->npwp)<div class="text-muted" style="font-size:12px;">NPWP: {{ $client->npwp }}</div>@endif
                    </td>
                    <td>{{ $client->company ?: '—' }}</td>
                    <td>{{ $client->email ?: '—' }}</td>
                    <td>{{ $client->phone ?: '—' }}</td>
                    <td>{{ $client->city ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $client->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $client->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-outline btn-icon" title="Detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning btn-icon" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Hapus klien ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        <h3>Belum ada klien</h3>
                        <p>Tambahkan klien pertama Anda</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
    <div class="pagination-wrapper">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
