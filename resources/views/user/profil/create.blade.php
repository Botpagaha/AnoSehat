@extends('layouts.user')
@section('title', 'Isi Profil Kesehatan')
@section('content')
<div style="max-width:600px">
    <h1 style="font-size:20px;font-weight:700;margin-bottom:4px">Profil Kesehatan</h1>
    <p style="color:var(--muted);font-size:13.5px;margin-bottom:24px">Data ini digunakan untuk menghitung kebutuhan kalori harianmu (Mifflin-St Jeor).</p>
    <div class="card">
        <div class="card-header"><span class="card-title">Data Fisik & Aktivitas</span></div>
        <div class="card-body">
            <form action="{{ route('user.profil.store') }}" method="POST">
                @csrf
                <div class="form-grid form-grid-3" style="margin-bottom:18px">
                    <div class="form-group" style="margin-bottom:0">
                        <label>Usia *</label>
                        <input type="number" name="usia" value="{{ old('usia') }}" min="10" max="100" placeholder="tahun" required>
                        @error('usia')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Berat Badan (kg) *</label>
                        <input type="number" name="berat_badan" value="{{ old('berat_badan') }}" min="20" max="300" step="0.1" placeholder="kg" required>
                        @error('berat_badan')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Tinggi Badan (cm) *</label>
                        <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan') }}" min="100" max="250" step="0.1" placeholder="cm" required>
                        @error('tinggi_badan')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="laki-laki" {{ old('jenis_kelamin')==='laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option value="perempuan" {{ old('jenis_kelamin')==='perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Tingkat Aktivitas *</label>
                    <select name="aktivitas" required>
                        <option value="">-- Pilih --</option>
                        <option value="rendah"        {{ old('aktivitas')==='rendah'?'selected':'' }}>Rendah — Jarang olahraga / kerja kantoran</option>
                        <option value="sedang"        {{ old('aktivitas')==='sedang'?'selected':'' }}>Sedang — Olahraga ringan 1-3x seminggu</option>
                        <option value="tinggi"        {{ old('aktivitas')==='tinggi'?'selected':'' }}>Tinggi — Olahraga 3-5x seminggu</option>
                        <option value="sangat_tinggi" {{ old('aktivitas')==='sangat_tinggi'?'selected':'' }}>Sangat Tinggi — Olahraga berat / kerja fisik</option>
                    </select>
                    @error('aktivitas')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Tujuan Diet *</label>
                    <select name="tujuan" required>
                        <option value="">-- Pilih --</option>
                        <option value="turun_berat" {{ old('tujuan')==='turun_berat'?'selected':'' }}>Turun Berat — Defisit 500 kkal/hari</option>
                        <option value="jaga_berat"  {{ old('tujuan')==='jaga_berat'?'selected':'' }}>Jaga Berat — Sesuai TDEE</option>
                        <option value="naik_berat"  {{ old('tujuan')==='naik_berat'?'selected':'' }}>Naik Berat — Surplus 300 kkal/hari</option>
                    </select>
                    @error('tujuan')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div id="previewKalori" style="display:none;padding:14px;background:var(--accent-dim);border:1px solid rgba(74,222,128,.3);border-radius:8px;margin-bottom:18px;font-size:13.5px">
                    Estimasi kebutuhan kalori: <strong id="hasilKalori" style="color:var(--accent);font-size:16px">-</strong> kkal/hari
                </div>
                <button type="submit" class="btn btn-primary">Simpan & Lihat Rekomendasi</button>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
['usia','berat_badan','tinggi_badan','jenis_kelamin','aktivitas','tujuan'].forEach(n=>{
    const el=document.querySelector('[name='+n+']');
    if(el){el.addEventListener('change',hitung);el.addEventListener('input',hitung);}
});
function hitung(){
    const usia=parseFloat(document.querySelector('[name=usia]').value);
    const bb=parseFloat(document.querySelector('[name=berat_badan]').value);
    const tb=parseFloat(document.querySelector('[name=tinggi_badan]').value);
    const jk=document.querySelector('[name=jenis_kelamin]').value;
    const akt=document.querySelector('[name=aktivitas]').value;
    const tuj=document.querySelector('[name=tujuan]').value;
    if(!usia||!bb||!tb||!jk||!akt||!tuj)return;
    let bmr=jk==='laki-laki'?(10*bb)+(6.25*tb)-(5*usia)+5:(10*bb)+(6.25*tb)-(5*usia)-161;
    const f={rendah:1.2,sedang:1.375,tinggi:1.55,sangat_tinggi:1.725};
    let tdee=bmr*(f[akt]||1.2);
    let kal=tuj==='turun_berat'?tdee-500:tuj==='naik_berat'?tdee+300:tdee;
    document.getElementById('hasilKalori').textContent=Math.round(kal);
    document.getElementById('previewKalori').style.display='block';
}
</script>
@endpush
