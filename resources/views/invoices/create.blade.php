@extends('layouts.app')
@section('title', 'Buat Invoice')
@section('page-title', 'Buat Invoice Baru')

@section('content')
<form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm">
@csrf

<div class="grid-2" style="align-items:start;">
    <!-- Left: Info Invoice -->
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header"><div class="card-title">Informasi Invoice</div></div>
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">No. Invoice <span class="required">*</span></label>
                        <input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number', $invoiceNumber) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" {{ old('status')=='draft' ? 'selected':'' }}>Draft</option>
                            <option value="sent"  {{ old('status')=='sent'  ? 'selected':'' }}>Terkirim</option>
                        </select>
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal Invoice <span class="required">*</span></label>
                        <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jatuh Tempo <span class="required">*</span></label>
                        <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Klien <span class="required">*</span></label>
                    <select name="client_id" class="form-control" required>
                        <option value="">— Pilih Klien —</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id')==$client->id ? 'selected':'' }}>
                            {{ $client->name }} @if($client->company)({{ $client->company }})@endif
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><div class="card-title">Catatan</div></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Catatan untuk Klien</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Terima kasih atas kepercayaan Anda...">{{ old('notes') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Syarat & Ketentuan</label>
                    <textarea name="terms" class="form-control" rows="3" placeholder="Pembayaran dalam 30 hari...">{{ old('terms') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Items + Summary -->
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Item Invoice</div>
                <button type="button" class="btn btn-outline btn-sm" onclick="addItem()">+ Tambah Item</button>
            </div>
            <div class="card-body" style="padding:0;">
                <div id="items-container">
                    <div class="item-row" style="padding:16px 20px; border-bottom:1px solid var(--border);">
                        <div class="form-row form-row-2" style="margin-bottom:8px;">
                            <div class="form-group" style="margin-bottom:0; grid-column:span 2;">
                                <label class="form-label">Deskripsi <span class="required">*</span></label>
                                <input type="text" name="items[0][description]" class="form-control" placeholder="Nama item / jasa" required>
                            </div>
                        </div>
                        <div class="form-row" style="grid-template-columns:1fr 1fr 1fr auto; gap:8px; align-items:flex-end;">
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Qty</label>
                                <input type="number" name="items[0][quantity]" class="form-control qty-input" min="0.01" step="0.01" value="1" required onchange="calcRow(this)">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="items[0][unit]" class="form-control" placeholder="pcs, jam...">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Harga Satuan</label>
                                <input type="number" name="items[0][unit_price]" class="form-control price-input" min="0" step="1" value="0" required onchange="calcRow(this)">
                            </div>
                            <div style="padding-bottom:2px;">
                                <button type="button" class="btn btn-danger btn-icon" onclick="removeItem(this)" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </div>
                        <div style="margin-top:8px; text-align:right; font-weight:600; color:var(--primary);">
                            Total: <span class="row-total">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding:16px 20px; border-top:1px solid var(--border); background:var(--surface-2);">
                <div style="display:flex; flex-direction:column; gap:8px; max-width:280px; margin-left:auto;">
                    <div style="display:flex; justify-content:space-between;">
                        <span class="text-muted">Subtotal</span>
                        <span class="font-semibold" id="display-subtotal">Rp 0</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="text-muted">PPN (%)</span>
                        <input type="number" name="tax_rate" id="tax_rate" class="form-control" style="width:80px; text-align:right;" min="0" max="100" step="0.01" value="{{ old('tax_rate', 0) }}" onchange="calcTotals()">
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="text-muted">Diskon (Rp)</span>
                        <input type="number" name="discount" id="discount" class="form-control" style="width:140px; text-align:right;" min="0" step="1" value="{{ old('discount', 0) }}" onchange="calcTotals()">
                    </div>
                    <div style="display:flex; justify-content:space-between; border-top:2px solid var(--border); padding-top:8px;">
                        <span class="font-bold" style="font-size:15px;">TOTAL</span>
                        <span class="font-bold" id="display-total" style="font-size:16px; color:var(--primary);">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:8px; justify-content:flex-end;">
            <a href="{{ route('invoices.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Invoice
            </button>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
let itemIndex = 1;

function fmt(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

function calcRow(input) {
    const row  = input.closest('.item-row');
    const qty  = parseFloat(row.querySelector('.qty-input').value)   || 0;
    const price= parseFloat(row.querySelector('.price-input').value) || 0;
    row.querySelector('.row-total').textContent = fmt(qty * price);
    calcTotals();
}

function calcTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('.qty-input').value)   || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        subtotal   += qty * price;
    });
    const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
    const discount= parseFloat(document.getElementById('discount').value) || 0;
    const taxAmt  = subtotal * (taxRate / 100);
    const total   = subtotal + taxAmt - discount;

    document.getElementById('display-subtotal').textContent = fmt(subtotal);
    document.getElementById('display-total').textContent    = fmt(total);
}

function addItem() {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.className = 'item-row';
    div.style.cssText = 'padding:16px 20px; border-bottom:1px solid var(--border);';
    div.innerHTML = `
        <div class="form-row form-row-2" style="margin-bottom:8px;">
            <div class="form-group" style="margin-bottom:0; grid-column:span 2;">
                <label class="form-label">Deskripsi *</label>
                <input type="text" name="items[${itemIndex}][description]" class="form-control" placeholder="Nama item / jasa" required>
            </div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr 1fr 1fr auto; gap:8px; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Qty</label>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control qty-input" min="0.01" step="0.01" value="1" required onchange="calcRow(this)">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Satuan</label>
                <input type="text" name="items[${itemIndex}][unit]" class="form-control" placeholder="pcs, jam...">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Harga Satuan</label>
                <input type="number" name="items[${itemIndex}][unit_price]" class="form-control price-input" min="0" step="1" value="0" required onchange="calcRow(this)">
            </div>
            <div style="padding-bottom:2px;">
                <button type="button" class="btn btn-danger btn-icon" onclick="removeItem(this)" title="Hapus">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>
        <div style="margin-top:8px; text-align:right; font-weight:600; color:var(--primary);">
            Total: <span class="row-total">Rp 0</span>
        </div>`;
    container.appendChild(div);
    itemIndex++;
}

function removeItem(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length <= 1) { alert('Minimal 1 item!'); return; }
    btn.closest('.item-row').remove();
    calcTotals();
}

calcTotals();
</script>
@endpush
