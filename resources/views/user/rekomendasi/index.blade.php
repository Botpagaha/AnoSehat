@extends('layouts.user')
@section('title', 'Rekomendasi Menu')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h1 style="font-size:20px;font-weight:700">Rekomendasi Menu Sehat</h1>
        <p style="color:var(--muted);font-size:13.5px;margin-top:3px">Menggunakan algoritma SAW (Simple Additive Weighting)</p>
    </div>
    <a href="{{ route('user.rekomendasi.riwayat') }}" class="btn btn-secondary">Riwayat</a>
</div>

@if(!$profil)
<div style="background:var(--surface);border:2px dashed var(--warn);border-radius:12px;padding:28px;text-align:center">
    <p style="color:var(--muted);margin-bottom:14px">Lengkapi profil kesehatan terlebih dahulu.</p>
    <a href="{{ route('user.profil.create') }}" class="btn btn-primary">Isi Profil</a>
</div>
@else

{{-- Panel hitung rekomendasi --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><span class="card-title">Hitung Rekomendasi Baru</span></div>
    <div class="card-body">
        <p style="color:var(--muted);font-size:13px;margin-bottom:14px">
            Kebutuhan kalori kamu: <strong style="color:var(--accent)">{{ $profil->kebutuhan_kalori }} kkal/hari</strong>.
            Pilih waktu makan untuk mendapatkan rekomendasi top 3 menu.
        </p>
        <form action="{{ route('user.rekomendasi.hitung') }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap">
            @csrf
            <select name="waktu_makan" style="width:auto;min-width:200px">
                <option value="sarapan">Sarapan (~{{ round($profil->kebutuhan_kalori*0.25) }} kkal)</option>
                <option value="makan_siang">Makan Siang (~{{ round($profil->kebutuhan_kalori*0.35) }} kkal)</option>
                <option value="makan_malam">Makan Malam (~{{ round($profil->kebutuhan_kalori*0.30) }} kkal)</option>
                <option value="snack">Snack (~{{ round($profil->kebutuhan_kalori*0.10) }} kkal)</option>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Hitung Rekomendasi SAW</button>
        </form>
    </div>
</div>

{{-- Hasil rekomendasi hari ini --}}
@if($rekomendasiHariIni->isEmpty())
<div style="text-align:center;padding:48px;color:var(--muted)">
    <div style="font-size:48px;margin-bottom:12px">🍽️</div>
    <p style="font-size:15px">Belum ada rekomendasi hari ini. Klik tombol di atas!</p>
</div>
@else
@php
    $waktuLabel = ['sarapan'=>'Sarapan','makan_siang'=>'Makan Siang','makan_malam'=>'Makan Malam','snack'=>'Snack'];
    $peringkatEmoji = ['1'=>'🥇','2'=>'🥈','3'=>'🥉'];
@endphp
@foreach($rekomendasiHariIni as $waktu => $items)
<div style="margin-bottom:20px">
    <h2 style="font-size:14px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px">
        {{ $waktuLabel[$waktu] ?? $waktu }}
    </h2>
    <div style="display:grid;gap:12px">
        @foreach($items as $r)
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:18px;{{ $r->peringkat==1?'border-color:rgba(74,222,128,.4);':'' }}">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px">
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:24px">{{ $peringkatEmoji[$r->peringkat] ?? '#'.$r->peringkat }}</span>
                    <div>
                        <div style="font-weight:700;font-size:16px">{{ $r->menu->nama_menu }}</div>
                        <div style="font-size:12px;color:var(--muted);margin-top:2px">{{ $r->menu->details->count() }} bahan · {{ $r->menu->deskripsi ?? '-' }}</div>
                    </div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:11px;color:var(--muted)">Skor SAW</div>
                    <div style="font-size:18px;font-weight:700;color:var(--accent)">{{ $r->skor_saw }}</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px">
                @foreach([['Kalori','total_kalori','kkal','#4ade80'],['Protein','total_protein','g','#60a5fa'],['Karbo','total_karbohidrat','g','#fbbf24'],['Lemak','total_lemak','g','#f87171'],['Serat','total_serat','g','#a78bfa']] as $g)
                <div style="text-align:center;padding:8px;background:var(--surface2);border-radius:8px">
                    <div style="font-size:10px;color:var(--muted);font-weight:600">{{ $g[0] }}</div>
                    <div style="font-size:14px;font-weight:700;color:{{ $g[3] }}">{{ $r->menu->{$g[1]} }}</div>
                    <div style="font-size:10px;color:var(--muted)">{{ $g[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endif
@endif
@endsection
