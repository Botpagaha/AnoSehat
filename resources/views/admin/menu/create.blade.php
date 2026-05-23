@extends('layouts.admin')

@section('title', 'Buat Menu')
@section('page-title', 'Buat Menu Baru')
@section('breadcrumb')
    <a href="{{ route('admin.menu.index') }}">Menu</a> › Buat Baru
@endsection

@section('content')
<div class="card" style="max-width:560px">
    <div class="card-header">
        <span class="card-title">Info Dasar Menu</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.menu.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Menu <span style="color:var(--danger)">*</span></label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu') }}"
                       placeholder="cth: Menu Sarapan Seimbang" required>
                @error('nama_menu') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Waktu Makan <span style="color:var(--danger)">*</span></label>
                <select name="waktu_makan" required>
                    <option value="">-- Pilih Waktu Makan --</option>
                    <option value="sarapan"     {{ old('waktu_makan') === 'sarapan'     ? 'selected' : '' }}>Sarapan</option>
                    <option value="makan_siang" {{ old('waktu_makan') === 'makan_siang' ? 'selected' : '' }}>Makan Siang</option>
                    <option value="makan_malam" {{ old('waktu_makan') === 'makan_malam' ? 'selected' : '' }}>Makan Malam</option>
                    <option value="snack"       {{ old('waktu_makan') === 'snack'       ? 'selected' : '' }}>Snack</option>
                </select>
                @error('waktu_makan') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          placeholder="Deskripsi singkat tentang menu ini…">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="padding:12px;background:var(--accent-dim);border-radius:8px;margin-bottom:18px;font-size:13px">
                💡 Setelah menu dibuat, kamu bisa langsung menambahkan bahan makanan dan total kalori akan dihitung otomatis.
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">Buat Menu & Tambah Bahan</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
