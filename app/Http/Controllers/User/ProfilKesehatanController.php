<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProfilKesehatan;
use Illuminate\Http\Request;

class ProfilKesehatanController extends Controller
{
    public function show()
    {
        $profil = ProfilKesehatan::where('user_id', auth()->id())->latest()->first();
        if (!$profil) return redirect()->route('user.profil.create');
        return view('user.profil.show', compact('profil'));
    }

    public function create()
    {
        $profil = ProfilKesehatan::where('user_id', auth()->id())->latest()->first();
        if ($profil) return redirect()->route('user.profil.edit', $profil);
        return view('user.profil.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $profil = new ProfilKesehatan($validated);
        $profil->user_id = auth()->id();
        $profil->kebutuhan_kalori = $profil->hitungKebutuhanKalori();
        $profil->save();

        return redirect()->route('user.rekomendasi.index')
            ->with('success', 'Profil tersimpan! Kebutuhan kalori kamu: ' . $profil->kebutuhan_kalori . ' kkal/hari.');
    }

    public function edit(ProfilKesehatan $profil)
    {
        abort_if($profil->user_id !== auth()->id(), 403);
        return view('user.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilKesehatan $profil)
    {
        abort_if($profil->user_id !== auth()->id(), 403);
        $validated = $this->validasi($request);
        $profil->fill($validated);
        $profil->kebutuhan_kalori = $profil->hitungKebutuhanKalori();
        $profil->save();

        return redirect()->route('user.rekomendasi.index')
            ->with('success', 'Profil diperbarui! Kebutuhan kalori kamu: ' . $profil->kebutuhan_kalori . ' kkal/hari.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'usia'          => 'required|integer|min:10|max:100',
            'berat_badan'   => 'required|numeric|min:20|max:300',
            'tinggi_badan'  => 'required|numeric|min:100|max:250',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'aktivitas'     => 'required|in:rendah,sedang,tinggi,sangat_tinggi',
            'tujuan'        => 'required|in:turun_berat,jaga_berat,naik_berat',
        ]);
    }
}
