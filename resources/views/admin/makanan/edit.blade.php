@extends('layouts.admin')

@section('title', 'Edit Makanan')
@section('page-title', 'Edit Makanan')
@section('breadcrumb')
    <a href="{{ route('admin.makanan.index') }}">Makanan</a> › Edit: {{ $makanan->nama }}
@endsection

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-header">
        <span class="card-title">Edit: {{ $makanan->nama }}</span>
        <small style="color:var(--muted);font-size:12px">Nilai gizi per 100 gram</small>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.makanan.update', $makanan) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-grid form-grid-2">
                <div class="form-group">
                    <label>Nama Makanan <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama"
                           value="{{ old('nama', $makanan->nama) }}" required>
                    @error('nama') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="kategori"
                           value="{{ old('kategori', $makanan->kategori) }}" required>
                    @error('kategori') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="padding:14px;background:var(--surface2);border-radius:10px;margin-bottom:18px">
                <div style="font-size:12px;font-weight:600;color:var(--muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:.05em">
                    Nilai Gizi (per 100 gram)
                </div>
                <div class="form-grid form-grid-3">
                    <div class="form-group" style="margin-bottom:0">
                        <label>Kalori (kkal)</label>
                        <input type="number" name="kalori"
                               value="{{ old('kalori', $makanan->kalori) }}" step="0.01" min="0" required>
                        @error('kalori') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Protein (g)</label>
                        <input type="number" name="protein"
                               value="{{ old('protein', $makanan->protein) }}" step="0.01" min="0" required>
                        @error('protein') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Karbohidrat (g)</label>
                        <input type="number" name="karbohidrat"
                               value="{{ old('karbohidrat', $makanan->karbohidrat) }}" step="0.01" min="0" required>
                        @error('karbohidrat') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0;margin-top:12px">
                        <label>Lemak (g)</label>
                        <input type="number" name="lemak"
                               value="{{ old('lemak', $makanan->lemak) }}" step="0.01" min="0" required>
                        @error('lemak') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0;margin-top:12px">
                        <label>Serat (g)</label>
                        <input type="number" name="serat"
                               value="{{ old('serat', $makanan->serat) }}" step="0.01" min="0" required>
                        @error('serat') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3">{{ old('keterangan', $makanan->keterangan) }}</textarea>
                @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.makanan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
