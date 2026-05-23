@extends('layouts.admin')

@section('title', 'Detail User — ' . $user->name)
@section('page-title', 'Detail Profil Pengguna')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">User</a> › {{ $user->name }}
@endsection

@section('topbar-action')
    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-secondary">Edit Akun User</a>
@endsection

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start;">

    {{-- Kiri: Informasi Otentikasi --}}
    <div class="card">
        <div class="card-header" style="background: var(--surface2)">
            <span class="card-title">Kredensial Akun</span>
        </div>
        <div class="table-wrap">
            <table>
                <tbody>
                    <tr>
                        <td style="width: 35%; font-weight: 600; color: var(--muted)">Nama Pengguna</td>
                        <td style="font-weight: 600">{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--muted)">Alamat Email</td>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--muted)">Status Otoritas</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-purple' : 'badge-blue' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--muted)">Tanggal Gabung</td>
                        <td>{{ $user->created_at->format('d F Y, H:i') }} WIB</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kanan: Berkas Kesehatan Terintegrasi (Relasi Model) --}}
    <div class="card">
        <div class="card-header" style="background: var(--accent-dim)">
            <span class="card-title" style="color: var(--accent)">Rekam Profil Kesehatan</span>
        </div>
        <div class="table-wrap">
            @if($user->profil)
                <table>
                    <tbody>
                        <tr>
                            <td style="width: 40%; font-weight: 600; color: var(--muted)">Tinggi Badan</td>
                            <td><strong style="color: var(--text)">{{ $user->profil->tinggi_badan }}</strong> cm</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; color: var(--muted)">Berat Badan</td>
                            <td><strong style="color: var(--text)">{{ $user->profil->berat_badan }}</strong> kg</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; color: var(--muted)">Usia Klien</td>
                            <td>{{ $user->profil->usia }} Tahun</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; color: var(--muted); vertical-align: top;">Riwayat Kesehatan</td>
                            <td style="line-height: 1.5; color: var(--text)">
                                {{ $user->profil->catatan_kesehatan ?? 'Tidak ada catatan medis khusus.' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            @else
                <div class="empty-state" style="padding: 40px 20px;">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="width: 36px; height: 36px;">
                        <path d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <p style="font-size: 13px;">Pengguna belum mengisi berkas ringkasan profil kesehatan mandiri.</p>
                </div>
            @endif
        </div>
    </div>

</div>

<div style="margin-top: 24px">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        ← Kembali ke Daftar User
    </a>
</div>
@endsection