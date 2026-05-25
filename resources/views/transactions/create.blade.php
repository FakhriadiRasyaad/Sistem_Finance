@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('page-title', $type === 'income' ? 'Tambah Pemasukan' : 'Tambah Pengeluaran')

@section('content')
<div style="max-width:640px; margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                @if($type === 'income')
                    <span style="color:#10b981;">●</span> Catat Pemasukan
                @else
                    <span style="color:#ef4444;">●</span> Catat Pengeluaran
                @endif
            </div>
            <div style="display:flex; gap:4px;">
                <a href="{{ route('transactions.create', ['type'=>'income']) }}" class="btn btn-sm {{ $type==='income' ? 'btn-success' : 'btn-outline' }}">Pemasukan</a>
                <a href="{{ route('transactions.create', ['type'=>'expense']) }}" class="btn btn-sm {{ $type==='expense' ? 'btn-danger' : 'btn-outline' }}">Pengeluaran</a>
            </div>
        </div>
        <form method="POST" action="{{ route('transactions.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Jumlah (Rp) <span class="required">*</span></label>
                        <input type="number" name="amount" class="form-control" min="1" step="1" value="{{ old('amount') }}" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal <span class="required">*</span></label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan <span class="required">*</span></label>
                    <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="Deskripsi singkat transaksi" required>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-control">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Metode Pembayaran <span class="required">*</span></label>
                        <select name="payment_method" class="form-control" required>
                            <option value="cash"     {{ old('payment_method')=='cash'     ? 'selected':'' }}>Tunai</option>
                            <option value="transfer" {{ old('payment_method')=='transfer' ? 'selected':'' }}>Transfer Bank</option>
                            <option value="qris"     {{ old('payment_method')=='qris'     ? 'selected':'' }}>QRIS</option>
                            <option value="cek"      {{ old('payment_method')=='cek'      ? 'selected':'' }}>Cek / Giro</option>
                            <option value="lainnya"  {{ old('payment_method')=='lainnya'  ? 'selected':'' }}>Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan tambahan...">{{ old('notes') }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Lampiran Bukti</label>
                    <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="text-muted" style="font-size:12px; margin-top:4px;">JPG, PNG, atau PDF · Maks 5MB</div>
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); display:flex; gap:8px; justify-content:flex-end;">
                <a href="{{ route('transactions.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn {{ $type==='income' ? 'btn-success' : 'btn-danger' }}">
                    Simpan {{ $type==='income' ? 'Pemasukan' : 'Pengeluaran' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
