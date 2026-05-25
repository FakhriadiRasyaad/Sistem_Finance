@extends('layouts.app')
@section('title', 'Detail Invoice ' . $invoice->invoice_number)
@section('page-title', 'Detail Invoice')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">{{ $invoice->invoice_number }}</div>
        <div class="page-header-sub">{{ $invoice->client->name }} · Dibuat {{ $invoice->created_at->diffForHumans() }}</div>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak
        </a>
        <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Unduh PDF
        </a>
        @if($invoice->status !== 'paid')
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">Edit</a>
        @endif
        <a href="{{ route('invoices.index') }}" class="btn btn-outline">Kembali</a>
    </div>
</div>

<div class="grid-2" style="align-items:start;">
    <div style="display:flex; flex-direction:column; gap:20px;">
        <!-- Invoice Info -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">Informasi Invoice</div>
                <span class="badge badge-{{ $invoice->status_badge }}" style="font-size:13px; padding:6px 14px;">{{ $invoice->status_label }}</span>
            </div>
            <div class="card-body">
                <table class="table" style="font-size:14px;">
                    <tr><td class="text-muted" style="width:40%; border:none; padding:8px 0;">No. Invoice</td><td style="border:none; padding:8px 0; font-weight:600;">{{ $invoice->invoice_number }}</td></tr>
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Klien</td><td style="border:none; padding:8px 0; font-weight:600;">{{ $invoice->client->name }}</td></tr>
                    @if($invoice->client->company)
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Perusahaan</td><td style="border:none; padding:8px 0;">{{ $invoice->client->company }}</td></tr>
                    @endif
                    @if($invoice->client->address)
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Alamat</td><td style="border:none; padding:8px 0;">{{ $invoice->client->address }}</td></tr>
                    @endif
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Tanggal Invoice</td><td style="border:none; padding:8px 0;">{{ $invoice->issue_date->format('d F Y') }}</td></tr>
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Jatuh Tempo</td>
                        <td style="border:none; padding:8px 0;" class="{{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-danger font-bold' : '' }}">
                            {{ $invoice->due_date->format('d F Y') }}
                            @if($invoice->due_date->isPast() && $invoice->status !== 'paid')
                                <span class="badge badge-danger" style="margin-left:4px;">Terlambat {{ $invoice->due_date->diffForHumans() }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr><td class="text-muted" style="border:none; padding:8px 0;">Dibuat oleh</td><td style="border:none; padding:8px 0;">{{ $invoice->user->name }}</td></tr>
                </table>
            </div>
        </div>

        <!-- Payment History -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">Riwayat Pembayaran</div>
                @if($invoice->status !== 'paid')
                <button class="btn btn-success btn-sm" onclick="document.getElementById('paymentModal').style.display='flex'">
                    + Upload Bukti Bayar
                </button>
                @endif
            </div>
            @if($invoice->payments->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead><tr><th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Bukti</th></tr></thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td class="font-semibold text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($payment->proof_file)
                                    <a href="{{ Storage::url($payment->proof_file) }}" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state" style="padding:30px;">
                <p>Belum ada pembayaran tercatat</p>
            </div>
            @endif

            <!-- Payment Summary -->
            <div style="padding:12px 20px; border-top:1px solid var(--border); background:var(--surface-2); display:flex; justify-content:space-between; font-size:14px;">
                <div>
                    <div class="text-muted">Sudah dibayar</div>
                    <div class="font-bold text-success" style="font-size:16px;">Rp {{ number_format($invoice->total_paid, 0, ',', '.') }}</div>
                </div>
                <div style="text-align:right;">
                    <div class="text-muted">Sisa tagihan</div>
                    <div class="font-bold {{ $invoice->remaining_amount > 0 ? 'text-danger' : 'text-success' }}" style="font-size:16px;">
                        Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Items Table + Summary -->
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header"><div class="card-title">Item Invoice</div></div>
            <div class="table-container">
                <table class="table">
                    <thead><tr><th>Deskripsi</th><th>Qty</th><th>Satuan</th><th>Harga</th><th style="text-align:right">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $item->description }}</td>
                            <td>{{ number_format($item->quantity, 2, ',', '.') }}</td>
                            <td class="text-muted">{{ $item->unit ?: '—' }}</td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td style="text-align:right; font-weight:600;">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Totals -->
            <div style="padding:16px 20px; border-top:1px solid var(--border); background:var(--surface-2);">
                <div style="max-width:260px; margin-left:auto; display:flex; flex-direction:column; gap:8px; font-size:14px;">
                    <div style="display:flex; justify-content:space-between;"><span class="text-muted">Subtotal</span><span>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span></div>
                    @if($invoice->tax_rate > 0)
                    <div style="display:flex; justify-content:space-between;"><span class="text-muted">PPN ({{ $invoice->tax_rate }}%)</span><span>Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</span></div>
                    @endif
                    @if($invoice->discount > 0)
                    <div style="display:flex; justify-content:space-between;"><span class="text-muted">Diskon</span><span class="text-danger">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</span></div>
                    @endif
                    <div style="display:flex; justify-content:space-between; border-top:2px solid var(--border); padding-top:8px;">
                        <span class="font-bold" style="font-size:15px;">TOTAL</span>
                        <span class="font-bold" style="font-size:17px; color:var(--primary);">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($invoice->notes || $invoice->terms)
        <div class="card">
            <div class="card-body">
                @if($invoice->notes)
                <div class="form-group" style="margin-bottom:8px;">
                    <label class="form-label">Catatan</label>
                    <p style="color:var(--text-secondary);">{{ $invoice->notes }}</p>
                </div>
                @endif
                @if($invoice->terms)
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Syarat & Ketentuan</label>
                    <p style="color:var(--text-secondary);">{{ $invoice->terms }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:100%; max-width:480px; margin:20px;">
        <div class="card-header">
            <div class="card-title">Upload Bukti Pembayaran</div>
            <button onclick="document.getElementById('paymentModal').style.display='none'" class="btn btn-outline btn-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('invoices.payment', $invoice) }}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Jumlah <span class="required">*</span></label>
                        <input type="number" name="amount" class="form-control" min="1" value="{{ $invoice->remaining_amount }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal <span class="required">*</span></label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Metode Pembayaran <span class="required">*</span></label>
                    <select name="payment_method" class="form-control" required>
                        <option value="transfer">Transfer Bank</option>
                        <option value="cash">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="cek">Cek / Giro</option>
                    </select>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Nama Bank</label>
                        <input type="text" name="bank_name" class="form-control" placeholder="BCA, Mandiri...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Rekening</label>
                        <input type="text" name="account_number" class="form-control" placeholder="12345678">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Bukti Pembayaran</label>
                    <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="text-muted" style="font-size:12px; margin-top:4px;">JPG, PNG, atau PDF · Maks 5MB</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('paymentModal').style.display='none'" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endsection
