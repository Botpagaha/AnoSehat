@extends('layouts.user')
@section('title', 'Riwayat Rekomendasi')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <h1 style="font-size:20px;font-weight:700">Riwayat Rekomendasi</h1>
    <a href="{{ route('user.rekomendasi.index') }}" class="btn btn-secondary">← Kembali</a>
</div>
<div class="card">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:13.5px">
            <thead>
                <tr>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);border-bottom:1px solid var(--border)">Tanggal</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);border-bottom:1px solid var(--border)">Waktu Makan</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);border-bottom:1px solid var(--border)">Menu</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);border-bottom:1px solid var(--border)">Peringkat</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);border-bottom:1px solid var(--border)">Skor SAW</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr style="border-bottom:1px solid var(--border)">
                    <td style="padding:12px 16px">{{ $r->tanggal->format('d M Y') }}</td>
                    <td style="padding:12px 16px">
                        <span class="badge badge-blue">{{ str_replace('_',' ',$r->waktu_makan) }}</span>
                    </td>
                    <td style="padding:12px 16px;font-weight:600">{{ $r->menu->nama_menu }}</td>
                    <td style="padding:12px 16px">
                        @php $em=['1'=>'🥇','2'=>'🥈','3'=>'🥉'] @endphp
                        {{ $em[$r->peringkat] ?? '' }} #{{ $r->peringkat }}
                    </td>
                    <td style="padding:12px 16px;color:var(--accent);font-weight:700">{{ $r->skor_saw }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding:40px;text-align:center;color:var(--muted)">Belum ada riwayat rekomendasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="display:flex;gap:4px;justify-content:center;margin-top:16px">
    {{ $riwayat->links('pagination::simple-bootstrap-5') }}
</div>
@endsection
