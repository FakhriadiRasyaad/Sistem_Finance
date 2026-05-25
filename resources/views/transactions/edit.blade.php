@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')
<div style="max-width:640px; margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                @if($transaction->type === 'income')
                    <span style="color:#10b981;">●</span> Edit Pemasukan
                @else
                    <span style="color:#ef4444;">●</span> Edit Pengeluaran
                @endif
            </div>
            <code style="font-size:12px; background:var(--bg); padding:4px 8px; border-radius:6px;">{{ $transaction->reference_no }}</code>
        </div>
        <form method="POST" action="{{ route('transactions.update', $transaction) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Jumlah (Rp) <span class="required">*</span></label>
                        <input type="number" name="amount" class="form-control" min="1" step="1" value="{{ old('amount', $transaction->amount) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal <span class="required">*</span></label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan <span class="required">*</span></label>
                    <input type="text" name="description" class="form-control" value="{{ old('description', $transaction->description) }}" required>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-control">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $transaction->category_id)==$cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Metode Pembayaran <span class="required">*</span></label>
                        <select name="payment_method" class="form-control" required>
                            @foreach(['cash'=>'Tunai','transfer'=>'Transfer Bank','qris'=>'QRIS','cek'=>'Cek / Giro','lainnya'=>'Lainnya'] as $val => $label)
                            <option value="{{ $val }}" {{ old('payment_method', $transaction->payment_method)==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes', $transaction->notes) }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Lampiran Bukti Baru</label>
                    @if($transaction->attachment)
                    <div style="margin-bottom:8px; padding:8px 12px; background:var(--bg); border-radius:8px; font-size:13px;">
                        File saat ini: <a href="{{ Storage::url($transaction->attachment) }}" target="_blank" style="color:var(--primary);">Lihat lampiran</a>
                    </div>
                    @endif
                    <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); display:flex; gap:8px; justify-content:flex-end;">
                <a href="{{ route('transactions.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
