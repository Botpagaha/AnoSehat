@extends('layouts.user')
@section('title', 'Edit Profil')
@section('content')
<div style="max-width:600px">
    <h1 style="font-size:20px;font-weight:700;margin-bottom:4px">Edit Profil Kesehatan</h1>
    <p style="color:var(--muted);font-size:13.5px;margin-bottom:24px">Perbarui data fisik dan aktivitasmu.</p>
    <div class="card">
        <div class="card-header"><span class="card-title">Data Fisik & Aktivitas</span></div>
        <div class="card-body">
            <form action="{{ route('user.profil.update', $profil) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-grid form-grid-3" style="margin-bottom:18px">
                    <div class="form-group" style="margin-bottom:0">
                        <label>Usia *</label>
                        <input type="number" name="usia" value="{{ old('usia',$profil->usia) }}" min="10" max="100" required>
                        @error('usia')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Berat Badan (kg) *</label>
                        <input type="number" name="berat_badan" value="{{ old('berat_badan',$profil->berat_badan) }}" step="0.1" min="20" required>
                        @error('berat_badan')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Tinggi Badan (cm) *</label>
                        <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan',$profil->tinggi_badan) }}" step="0.1" min="100" required>
                        @error('tinggi_badan')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required>
                        <option value="laki-laki" {{ old('jenis_kelamin',$profil->jenis_kelamin)==='laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option value="perempuan" {{ old('jenis_kelamin',$profil->jenis_kelamin)==='perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tingkat Aktivitas *</label>
                    <select name="aktivitas" required>
                        <option value="rendah"        {{ old('aktivitas',$profil->aktivitas)==='rendah'?'selected':'' }}>Rendah</option>
                        <option value="sedang"        {{ old('aktivitas',$profil->aktivitas)==='sedang'?'selected':'' }}>Sedang</option>
                        <option value="tinggi"        {{ old('aktivitas',$profil->aktivitas)==='tinggi'?'selected':'' }}>Tinggi</option>
                        <option value="sangat_tinggi" {{ old('aktivitas',$profil->aktivitas)==='sangat_tinggi'?'selected':'' }}>Sangat Tinggi</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tujuan Diet *</label>
                    <select name="tujuan" required>
                        <option value="turun_berat" {{ old('tujuan',$profil->tujuan)==='turun_berat'?'selected':'' }}>Turun Berat</option>
                        <option value="jaga_berat"  {{ old('tujuan',$profil->tujuan)==='jaga_berat'?'selected':'' }}>Jaga Berat</option>
                        <option value="naik_berat"  {{ old('tujuan',$profil->tujuan)==='naik_berat'?'selected':'' }}>Naik Berat</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
