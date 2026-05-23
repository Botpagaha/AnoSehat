@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Makanan</div>
        <div class="stat-value" style="color:#4ade80">{{ $stats['total_makanan'] }}</div>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">data nutrisi tersedia</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Menu</div>
        <div class="stat-value" style="color:#60a5fa">{{ $stats['total_menu'] }}</div>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">menu sehat terdaftar</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total User</div>
        <div class="stat-value" style="color:#fbbf24">{{ $stats['total_user'] }}</div>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">pengguna aktif</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Akses Cepat</span>
    </div>
    <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <a href="{{ route('admin.makanan.create') }}" class="btn btn-secondary" style="justify-content:center;padding:14px">
            + Tambah Makanan Baru
        </a>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-secondary" style="justify-content:center;padding:14px">
            + Buat Menu Baru
        </a>
    </div>
</div>
@endsection
