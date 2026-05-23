@extends('layouts.user')
@section('title', 'Dashboard')
@section('content')
<div style="margin-bottom:24px">
    <h1 style="font-size:22px;font-weight:700">Halo, {{ auth()->user()->name }}! 👋</h1>
    <p style="color:var(--muted);font-size:14px;margin-top:4px">Selamat datang di AnoSehat — sistem rekomendasi menu makanan sehat.</p>
</div>

@if(!$profil)
<div style="background:var(--surface);border:2px dashed var(--warn);border-radius:12px;padding:32px;text-align:center">
    <div style="font-size:40px;margin-bottom:12px">📋</div>
    <h2 style="font-size:17px;font-weight:700;margin-bottom:8px">Profil kesehatan belum diisi</h2>
    <p style="color:var(--muted);font-size:13.5px;margin-bottom:20px">Lengkapi data BB, TB, usia, dan aktivitasmu agar kami bisa menghitung kebutuhan kalori harian dan memberikan rekomendasi menu yang tepat.</p>
    <a href="{{ route('user.profil.create') }}" class="btn btn-primary">Isi Profil Sekarang</a>
</div>
@else
@php
    $imt = $profil->hitungIMT();
    $kategoriIMT = $profil->kategoriIMT();
    $imtColor = match($kategoriIMT) { 'Normal'=>'#4ade80','Kurus'=>'#60a5fa','Gemuk'=>'#fbbf24',default=>'#f87171' };
    $tujuanLabel = ['turun_berat'=>'Turun Berat','jaga_berat'=>'Jaga Berat','naik_berat'=>'Naik Berat'];
@endphp
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px">
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em">Kebutuhan Kalori</div>
        <div style="font-size:26px;font-weight:700;color:#4ade80;margin-top:5px">{{ $profil->kebutuhan_kalori }}</div>
        <div style="font-size:11px;color:var(--muted)">kkal / hari</div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em">IMT</div>
        <div style="font-size:26px;font-weight:700;color:{{ $imtColor }};margin-top:5px">{{ $imt }}</div>
        <div style="font-size:11px;color:{{ $imtColor }}">{{ $kategoriIMT }}</div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em">Berat / Tinggi</div>
        <div style="font-size:22px;font-weight:700;margin-top:5px">{{ $profil->berat_badan }} kg</div>
        <div style="font-size:11px;color:var(--muted)">{{ $profil->tinggi_badan }} cm</div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em">Tujuan</div>
        <div style="font-size:16px;font-weight:700;margin-top:5px">{{ $tujuanLabel[$profil->tujuan] ?? $profil->tujuan }}</div>
        <div style="font-size:11px;color:var(--muted)">{{ str_replace('_',' ',$profil->aktivitas) }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Rekomendasi Menu Hari Ini</span>
        <a href="{{ route('user.rekomendasi.index') }}" class="btn btn-secondary" style="padding:6px 14px;font-size:12px">Lihat Semua</a>
    </div>
    <div class="card-body">
        @if($rekomendasiHariIni->isEmpty())
            <div style="text-align:center;padding:32px;color:var(--muted)">
                <div style="font-size:32px;margin-bottom:10px">🍽️</div>
                <p style="font-size:14px;margin-bottom:16px">Belum ada rekomendasi hari ini.</p>
                <a href="{{ route('user.rekomendasi.index') }}" class="btn btn-primary">Dapatkan Rekomendasi</a>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:8px">
                @foreach($rekomendasiHariIni as $r)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:var(--surface2);border-radius:8px">
                    <div style="display:flex;align-items:center;gap:12px">
                        <div style="width:28px;height:28px;background:var(--accent-dim);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:var(--accent)">#{{ $r->peringkat }}</div>
                        <div>
                            <div style="font-weight:600;font-size:14px">{{ $r->menu->nama_menu }}</div>
                            <div style="font-size:12px;color:var(--muted)">{{ str_replace('_',' ',$r->waktu_makan) }} · {{ $r->menu->total_kalori }} kkal</div>
                        </div>
                    </div>
                    <div style="font-size:12px;color:var(--muted)">Skor: <strong style="color:var(--accent)">{{ $r->skor_saw }}</strong></div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endif
@endsection
