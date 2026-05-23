@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Admin</a> › Kelola User
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Pengguna Sistem</span>
    </div>
    <div class="card-body" style="padding-bottom:0">

        {{-- Fitur Pencarian & Filter --}}
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Cari nama atau email user..." value="{{ request('search') }}" style="max-width: 300px;">
            <select name="role" style="max-width:180px">
                <option value="">Semua Role</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request('search') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background:transparent; border-color:transparent; color:var(--muted)">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat Email</th>
                        <th>Hak Akses (Role)</th>
                        <th style="text-align: center; width: 220px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                    <tr>
                        <td style="color: var(--muted)">{{ $index + 1 }}</td>
                        <td style="font-weight: 600">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-purple' : 'badge-blue' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; justify-content: center;">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                      onsubmit="return confirm('Hapus pengguna ini dari sistem?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                                <p>Tidak ada data pengguna yang ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection