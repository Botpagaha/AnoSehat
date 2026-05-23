<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProfilKesehatan;
use App\Models\Rekomendasi;

class UserController extends Controller
{
    public function dashboard()
    {
        $user   = auth()->user();
        $profil = ProfilKesehatan::where('user_id', $user->id)->latest()->first();

        $rekomendasiHariIni = Rekomendasi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->with('menu')
            ->orderBy('peringkat')
            ->get();

        return view('user.dashboard', compact('user', 'profil', 'rekomendasiHariIni'));
    }
}
