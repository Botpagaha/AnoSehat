@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit Pengguna')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">User</a> › {{ $user->name }} › Edit
@endsection

@section('content')
<div class="card" style="max-width: 560px">
    <div class="card-header">
        <span class="card-title">Ubah Informasi Hak Akses Akun</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap <span style="color: var(--danger)">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Alamat Email <span style="color: var(--danger)">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Otoritas Pengguna (Role) <span style="color: var(--danger)">*</span></label>
                <select name="role" required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Pasien/Klien)</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
                </select>
                @error('role') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection