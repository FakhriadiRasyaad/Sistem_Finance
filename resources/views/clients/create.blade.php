@extends('layouts.app')
@section('title', 'Tambah Klien')
@section('page-title', 'Tambah Klien')

@section('content')
<div style="max-width:680px; margin:0 auto;">
    <div class="card">
        <div class="card-header"><div class="card-title">Data Klien Baru</div></div>
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Budi Santoso" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="PT. Contoh Indonesia">
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Jl. ...">{{ old('address') }}</textarea>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Jakarta">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control" value="{{ old('npwp') }}" placeholder="00.000.000.0-000.000">
                    </div>
                </div>
            </div>
            <div style="padding:16px 20px; border-top:1px solid var(--border); display:flex; gap:8px; justify-content:flex-end;">
                <a href="{{ route('clients.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Klien</button>
            </div>
        </form>
    </div>
</div>
@endsection
