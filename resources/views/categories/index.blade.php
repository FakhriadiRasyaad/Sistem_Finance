@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="grid-2" style="align-items:start;">
    <!-- Income Categories -->
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="color:#10b981;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                Kategori Pemasukan
            </div>
            <span class="badge badge-success">{{ $incomeCategories->count() }}</span>
        </div>
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Nama</th><th>Warna</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($incomeCategories as $cat)
                    <tr>
                        <td class="font-semibold">{{ $cat->name }}</td>
                        <td><span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:16px;height:16px;border-radius:4px;background:{{ $cat->color }};display:inline-block;"></span>{{ $cat->color }}</span></td>
                        <td><span class="badge {{ $cat->is_active ? 'badge-success':'badge-secondary' }}">{{ $cat->is_active ? 'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted" style="text-align:center; padding:20px;">Belum ada kategori</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Add Income Category -->
        <div style="padding:16px 20px; border-top:1px solid var(--border); background:var(--surface-2);">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <input type="hidden" name="type" value="income">
                <div class="form-row" style="grid-template-columns:1fr auto auto;">
                    <input type="text" name="name" class="form-control" placeholder="Nama kategori baru..." required>
                    <input type="color" name="color" class="form-control" value="#10b981" style="width:48px; padding:4px; cursor:pointer;">
                    <button type="submit" class="btn btn-success">+ Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Expense Categories -->
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="color:#ef4444;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/></svg>
                Kategori Pengeluaran
            </div>
            <span class="badge badge-danger">{{ $expenseCategories->count() }}</span>
        </div>
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Nama</th><th>Warna</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($expenseCategories as $cat)
                    <tr>
                        <td class="font-semibold">{{ $cat->name }}</td>
                        <td><span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:16px;height:16px;border-radius:4px;background:{{ $cat->color }};display:inline-block;"></span>{{ $cat->color }}</span></td>
                        <td><span class="badge {{ $cat->is_active ? 'badge-success':'badge-secondary' }}">{{ $cat->is_active ? 'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted" style="text-align:center; padding:20px;">Belum ada kategori</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:16px 20px; border-top:1px solid var(--border); background:var(--surface-2);">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <input type="hidden" name="type" value="expense">
                <div class="form-row" style="grid-template-columns:1fr auto auto;">
                    <input type="text" name="name" class="form-control" placeholder="Nama kategori baru..." required>
                    <input type="color" name="color" class="form-control" value="#ef4444" style="width:48px; padding:4px; cursor:pointer;">
                    <button type="submit" class="btn btn-danger">+ Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
