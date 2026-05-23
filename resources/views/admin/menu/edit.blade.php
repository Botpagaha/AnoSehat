@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')
@section('breadcrumb')
    <a href="{{ route('admin.menu.index') }}">Menu</a> ›
    <a href="{{ route('admin.menu.show', $menu) }}">{{ $menu->nama_menu }}</a> › Edit
@endsection

@section('content')
<div class="card" style="max-width:560px">
    <div class="card-header">
        <span class="card-title">Edit Info Menu</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.menu.update', $menu) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Nama Menu <span style="color:var(--danger)">*</span></label>
                <input type="text" name="nama_menu"
                       value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                @error('nama_menu') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Waktu Makan <span style="color:var(--danger)">*</span></label>
                <select name="waktu_makan" required>
                    <option value="sarapan"     {{ old('waktu_makan', $menu->waktu_makan) === 'sarapan'     ? 'selected' : '' }}>Sarapan</option>
                    <option value="makan_siang" {{ old('waktu_makan', $menu->waktu_makan) === 'makan_siang' ? 'selected' : '' }}>Makan Siang</option>
                    <option value="makan_malam" {{ old('waktu_makan', $menu->waktu_makan) === 'makan_malam' ? 'selected' : '' }}>Makan Malam</option>
                    <option value="snack"       {{ old('waktu_makan', $menu->waktu_makan) === 'snack'       ? 'selected' : '' }}>Snack</option>
                </select>
                @error('waktu_makan') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.menu.show', $menu) }}" class="btn btn-secondary">Kembali ke Bahan</a>
            </div>
        </form>
    </div>
</div>
@endsection
