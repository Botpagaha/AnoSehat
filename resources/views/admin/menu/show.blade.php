@extends('layouts.admin')

@section('title', $menu->nama_menu)
@section('page-title', $menu->nama_menu)
@section('breadcrumb')
    <a href="{{ route('admin.menu.index') }}">Menu</a> › Kelola Bahan
@endsection

@section('topbar-action')
    <a href="{{ route('admin.menu.edit', $menu) }}" class="btn btn-secondary">Edit Info Menu</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">

    {{-- Kiri: Daftar Bahan --}}
    <div>
        {{-- Ringkasan Gizi --}}
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:20px">
            @php
                $giziItems = [
                    ['label'=>'Kalori','val'=>$menu->total_kalori,'unit'=>'kkal','color'=>'#4ade80'],
                    ['label'=>'Protein','val'=>$menu->total_protein,'unit'=>'g','color'=>'#60a5fa'],
                    ['label'=>'Karbo','val'=>$menu->total_karbohidrat,'unit'=>'g','color'=>'#fbbf24'],
                    ['label'=>'Lemak','val'=>$menu->total_lemak,'unit'=>'g','color'=>'#f87171'],
                    ['label'=>'Serat','val'=>$menu->total_serat,'unit'=>'g','color'=>'#a78bfa'],
                ];
            @endphp
            @foreach($giziItems as $g)
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:14px;text-align:center">
                <div style="font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.04em">{{ $g['label'] }}</div>
                <div style="font-size:22px;font-weight:700;color:{{ $g['color'] }};margin-top:4px">{{ $g['val'] }}</div>
                <div style="font-size:11px;color:var(--muted)">{{ $g['unit'] }}</div>
            </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Bahan Makanan ({{ $menu->details->count() }})</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Makanan</th>
                            <th>Porsi</th>
                            <th>Kalori</th>
                            <th>Protein</th>
                            <th>Karbo</th>
                            <th>Lemak</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menu->details as $detail)
                        <tr>
                            <td style="font-weight:600">{{ $detail->makanan->nama }}</td>
                            <td>{{ $detail->porsi }} {{ $detail->satuan }}</td>
                            <td>{{ $detail->kalori_porsi }} kkal</td>
                            <td>{{ $detail->protein_porsi }} g</td>
                            <td>{{ $detail->karbohidrat_porsi }} g</td>
                            <td>{{ $detail->lemak_porsi }} g</td>
                            <td>
                                <form action="{{ route('admin.menu.bahan.hapus', [$menu, $detail]) }}" method="POST"
                                      onsubmit="return confirm('Hapus bahan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <p>Belum ada bahan. Tambahkan dari panel kanan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Kanan: Form Tambah Bahan --}}
    <div class="card" style="position:sticky;top:20px">
        <div class="card-header">
            <span class="card-title">+ Tambah Bahan</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.menu.bahan.tambah', $menu) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Pilih Makanan</label>
                    <select name="makanan_id" id="makananSelect" required>
                        <option value="">-- Pilih makanan --</option>
                        @foreach($makanans as $m)
                            <option value="{{ $m->id }}"
                                    data-kalori="{{ $m->kalori }}"
                                    data-protein="{{ $m->protein }}"
                                    data-karbo="{{ $m->karbohidrat }}"
                                    data-lemak="{{ $m->lemak }}">
                                {{ $m->nama }} ({{ $m->kategori }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Preview gizi per 100g --}}
                <div id="giziPreview" style="display:none;padding:10px;background:var(--surface2);border-radius:8px;margin-bottom:14px;font-size:12px">
                    <div style="font-weight:600;margin-bottom:6px;color:var(--muted)">Per 100g:</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px">
                        <span>Kalori: <strong id="pvKal">-</strong> kkal</span>
                        <span>Protein: <strong id="pvPro">-</strong> g</span>
                        <span>Karbo: <strong id="pvKarbo">-</strong> g</span>
                        <span>Lemak: <strong id="pvLemak">-</strong> g</span>
                    </div>
                </div>

                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>Porsi (gram)</label>
                        <input type="number" name="porsi" id="porsiInput" value="{{ old('porsi', 100) }}"
                               min="1" step="1" required>
                        @error('porsi') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" value="{{ old('satuan', 'gram') }}"
                               placeholder="gram / sdm / pcs" required>
                        @error('satuan') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Preview kalori setelah input porsi --}}
                <div id="estimasiBox" style="display:none;padding:10px;background:var(--accent-dim);border-radius:8px;margin-bottom:14px;font-size:13px">
                    Estimasi kalori: <strong id="estimasiKal" style="color:var(--accent)">-</strong> kkal
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Tambah ke Menu</button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const select   = document.getElementById('makananSelect');
    const porsiIn  = document.getElementById('porsiInput');
    const preview  = document.getElementById('giziPreview');
    const estimasi = document.getElementById('estimasiBox');

    function updatePreview() {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) { preview.style.display = 'none'; estimasi.style.display = 'none'; return; }

        const kal   = parseFloat(opt.dataset.kalori)  || 0;
        const pro   = parseFloat(opt.dataset.protein) || 0;
        const karbo = parseFloat(opt.dataset.karbo)   || 0;
        const lemak = parseFloat(opt.dataset.lemak)   || 0;
        const porsi = parseFloat(porsiIn.value)        || 0;
        const rasio = porsi / 100;

        document.getElementById('pvKal').textContent   = kal;
        document.getElementById('pvPro').textContent   = pro;
        document.getElementById('pvKarbo').textContent = karbo;
        document.getElementById('pvLemak').textContent = lemak;
        document.getElementById('estimasiKal').textContent = (kal * rasio).toFixed(1);

        preview.style.display   = 'block';
        estimasi.style.display  = 'block';
    }

    select.addEventListener('change', updatePreview);
    porsiIn.addEventListener('input', updatePreview);
</script>
@endpush
