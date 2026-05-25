@extends('layouts.app')
@section('title', 'Edit Invoice')
@section('page-title', 'Edit Invoice')

@section('content')
<form method="POST" action="{{ route('invoices.update', $invoice) }}" id="invoiceForm">
@csrf @method('PUT')

<div class="grid-2" style="align-items:start;">
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header"><div class="card-title">Informasi Invoice</div></div>
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">No. Invoice</label>
                        <input type="text" class="form-control" value="{{ $invoice->invoice_number }}" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','paid'=>'Lunas','overdue'=>'Jatuh Tempo','cancelled'=>'Dibatalkan'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $invoice->status)==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal Invoice <span class="required">*</span></label>
                        <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jatuh Tempo <span class="required">*</span></label>
                        <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Klien <span class="required">*</span></label>
                    <select name="client_id" class="form-control" required>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id)==$client->id ? 'selected':'' }}>
                            {{ $client->name }} @if($client->company)({{ $client->company }})@endif
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Syarat & Ketentuan</label>
                    <textarea name="terms" class="form-control" rows="3">{{ old('terms', $invoice->terms) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Item Invoice</div>
                <button type="button" class="btn btn-outline btn-sm" onclick="addItem()">+ Tambah Item</button>
            </div>
            <div class="card-body" style="padding:0;">
                <div id="items-container">
                    @foreach($invoice->items as $i => $item)
                    <div class="item-row" style="padding:16px 20px; border-bottom:1px solid var(--border);">
                        <div class="form-row form-row-2" style="margin-bottom:8px;">
                            <div class="form-group" style="margin-bottom:0; grid-column:span 2;">
                                <label class="form-label">Deskripsi *</label>
                                <input type="text" name="items[{{ $i }}][description]" class="form-control" value="{{ $item->description }}" required>
                            </div>
                        </div>
                        <div class="form-row" style="grid-template-columns:1fr 1fr 1fr auto; gap:8px; align-items:flex-end;">
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Qty</label>
                                <input type="number" name="items[{{ $i }}][quantity]" class="form-control qty-input" min="0.01" step="0.01" value="{{ $item->quantity }}" required onchange="calcRow(this)">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="items[{{ $i }}][unit]" class="form-control" value="{{ $item->unit }}">
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label">Harga Satuan</label>
                                <input type="number" name="items[{{ $i }}][unit_price]" class="form-control price-input" min="0" step="1" value="{{ $item->unit_price }}" required onchange="calcRow(this)">
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger btn-icon" onclick="removeItem(this)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </div>
                        <div style="margin-top:8px; text-align:right; font-weight:600; color:var(--primary);">
                            Total: <span class="row-total">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); background:var(--surface-2);">
                <div style="display:flex; flex-direction:column; gap:8px; max-width:280px; margin-left:auto;">
                    <div style="display:flex; justify-content:space-between;">
                        <span class="text-muted">Subtotal</span>
                        <span class="font-semibold" id="display-subtotal">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="text-muted">PPN (%)</span>
                        <input type="number" name="tax_rate" id="tax_rate" class="form-control" style="width:80px; text-align:right;" min="0" max="100" step="0.01" value="{{ old('tax_rate', $invoice->tax_rate) }}" onchange="calcTotals()">
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="text-muted">Diskon (Rp)</span>
                        <input type="number" name="discount" id="discount" class="form-control" style="width:140px; text-align:right;" min="0" step="1" value="{{ old('discount', $invoice->discount) }}" onchange="calcTotals()">
                    </div>
                    <div style="display:flex; justify-content:space-between; border-top:2px solid var(--border); padding-top:8px;">
                        <span class="font-bold" style="font-size:15px;">TOTAL</span>
                        <span class="font-bold" id="display-total" style="font-size:16px; color:var(--primary);">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:8px; justify-content:flex-end;">
            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
let itemIndex = {{ $invoice->items->count() }};
function fmt(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
function calcRow(input) {
    const row = input.closest('.item-row');
    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input').value) || 0;
    row.querySelector('.row-total').textContent = fmt(qty * price);
    calcTotals();
}
function calcTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        subtotal += (parseFloat(row.querySelector('.qty-input').value)||0) * (parseFloat(row.querySelector('.price-input').value)||0);
    });
    const tax = parseFloat(document.getElementById('tax_rate').value)||0;
    const disc = parseFloat(document.getElementById('discount').value)||0;
    document.getElementById('display-subtotal').textContent = fmt(subtotal);
    document.getElementById('display-total').textContent = fmt(subtotal + subtotal*(tax/100) - disc);
}
function addItem() {
    const c = document.getElementById('items-container');
    const d = document.createElement('div');
    d.className='item-row';
    d.style.cssText='padding:16px 20px; border-bottom:1px solid var(--border);';
    d.innerHTML=`<div class="form-row form-row-2" style="margin-bottom:8px;"><div class="form-group" style="margin-bottom:0;grid-column:span 2;"><label class="form-label">Deskripsi *</label><input type="text" name="items[${itemIndex}][description]" class="form-control" required></div></div><div class="form-row" style="grid-template-columns:1fr 1fr 1fr auto;gap:8px;align-items:flex-end;"><div class="form-group" style="margin-bottom:0;"><label class="form-label">Qty</label><input type="number" name="items[${itemIndex}][quantity]" class="form-control qty-input" min="0.01" step="0.01" value="1" required onchange="calcRow(this)"></div><div class="form-group" style="margin-bottom:0;"><label class="form-label">Satuan</label><input type="text" name="items[${itemIndex}][unit]" class="form-control"></div><div class="form-group" style="margin-bottom:0;"><label class="form-label">Harga Satuan</label><input type="number" name="items[${itemIndex}][unit_price]" class="form-control price-input" min="0" step="1" value="0" required onchange="calcRow(this)"></div><div><button type="button" class="btn btn-danger btn-icon" onclick="removeItem(this)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button></div></div><div style="margin-top:8px;text-align:right;font-weight:600;color:var(--primary);">Total: <span class="row-total">Rp 0</span></div>`;
    c.appendChild(d); itemIndex++;
}
function removeItem(btn) {
    if(document.querySelectorAll('.item-row').length<=1){alert('Minimal 1 item!');return;}
    btn.closest('.item-row').remove(); calcTotals();
}
calcTotals();
</script>
@endpush
