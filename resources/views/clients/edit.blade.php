@extends('layouts.app')
@section('title', 'Edit Klien')
@section('page-title', 'Edit Klien')

@section('content')
<div style="max-width:680px; margin:0 auto;">
    <div class="card">
        <div class="card-header"><div class="card-title">Edit Data Klien</div></div>
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company', $client->company) }}">
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $client->address) }}</textarea>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $client->city) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control" value="{{ old('npwp', $client->npwp) }}">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ $client->is_active ? 'selected':'' }}>Aktif</option>
                        <option value="0" {{ !$client->is_active ? 'selected':'' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); display:flex; gap:8px; justify-content:flex-end;">
                <a href="{{ route('clients.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
