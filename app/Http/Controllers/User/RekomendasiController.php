<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\ProfilKesehatan;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    private array $bobot = [
        'kalori'  => 0.40,
        'protein' => 0.25,
        'serat'   => 0.20,
        'lemak'   => 0.15,
    ];

    public function index()
    {
        $profil = ProfilKesehatan::where('user_id', auth()->id())->latest()->first();

        $rekomendasiHariIni = Rekomendasi::where('user_id', auth()->id())
            ->whereDate('tanggal', today())
            ->with('menu.details.makanan')
            ->orderBy('waktu_makan')
            ->orderBy('peringkat')
            ->get()
            ->groupBy('waktu_makan');

        return view('user.rekomendasi.index', compact('profil', 'rekomendasiHariIni'));
    }

    public function hitung(Request $request)
    {
        $profil = ProfilKesehatan::where('user_id', auth()->id())->latest()->first();

        if (!$profil) {
            return redirect()->route('user.profil.create')
                ->with('error', 'Lengkapi profil kesehatan terlebih dahulu.');
        }

        $waktuMakan = $request->input('waktu_makan', 'sarapan');

        Rekomendasi::where('user_id', auth()->id())
            ->whereDate('tanggal', today())
            ->where('waktu_makan', $waktuMakan)
            ->delete();

        $menus = Menu::where('waktu_makan', $waktuMakan)
            ->where('total_kalori', '>', 0)
            ->get();

        if ($menus->isEmpty()) {
            return back()->with('error', 'Belum ada menu untuk waktu makan ' . str_replace('_', ' ', $waktuMakan) . '. Hubungi admin.');
        }

        $targetKalori = $this->targetKaloriPerWaktu($profil->kebutuhan_kalori, $waktuMakan);
        $hasil = $this->hitungSAW($menus, $targetKalori);

        $top3 = array_slice($hasil, 0, 3);
        foreach ($top3 as $peringkat => $item) {
            Rekomendasi::create([
                'user_id'     => auth()->id(),
                'menu_id'     => $item['menu']->id,
                'skor_saw'    => $item['skor'],
                'peringkat'   => $peringkat + 1,
                'tanggal'     => today(),
                'waktu_makan' => $waktuMakan,
            ]);
        }

        return redirect()->route('user.rekomendasi.index')
            ->with('success', 'Rekomendasi ' . str_replace('_', ' ', $waktuMakan) . ' berhasil dihitung!');
    }

    public function riwayat()
    {
        $riwayat = Rekomendasi::where('user_id', auth()->id())
            ->with('menu')
            ->latest('tanggal')
            ->paginate(15);

        return view('user.rekomendasi.riwayat', compact('riwayat'));
    }

    public function show($id)
    {
        $rekomendasi = Rekomendasi::where('user_id', auth()->id())
            ->with('menu.details.makanan')
            ->findOrFail($id);

        return view('user.rekomendasi.show', compact('rekomendasi'));
    }

    private function hitungSAW($menus, float $targetKalori): array
    {
        if ($menus->isEmpty()) return [];

        $data = $menus->map(fn($m) => [
            'menu'    => $m,
            'kalori'  => (float) $m->total_kalori,
            'protein' => (float) $m->total_protein,
            'serat'   => (float) $m->total_serat,
            'lemak'   => (float) $m->total_lemak,
        ])->toArray();

        $maxProtein = max(array_column($data, 'protein')) ?: 1;
        $maxSerat   = max(array_column($data, 'serat'))   ?: 1;
        $maxLemak   = max(array_column($data, 'lemak'))   ?: 1;
        $selisihArr = array_map(fn($r) => abs($r['kalori'] - $targetKalori), $data);
        $selisihMax = max($selisihArr) ?: 1;

        foreach ($data as &$row) {
            $normKalori  = 1 - (abs($row['kalori'] - $targetKalori) / $selisihMax);
            $normProtein = $row['protein'] / $maxProtein;
            $normSerat   = $row['serat']   / $maxSerat;
            $normLemak   = ($maxLemak - $row['lemak']) / $maxLemak;

            $row['skor'] = round(
                ($normKalori  * $this->bobot['kalori'])  +
                ($normProtein * $this->bobot['protein']) +
                ($normSerat   * $this->bobot['serat'])   +
                ($normLemak   * $this->bobot['lemak']),
                4
            );
        }
        unset($row);

        usort($data, fn($a, $b) => $b['skor'] <=> $a['skor']);
        return $data;
    }

    private function targetKaloriPerWaktu(float $total, string $waktu): float
    {
        return match ($waktu) {
            'sarapan'     => round($total * 0.25, 2),
            'makan_siang' => round($total * 0.35, 2),
            'makan_malam' => round($total * 0.30, 2),
            'snack'       => round($total * 0.10, 2),
            default       => round($total * 0.25, 2),
        };
    }
}
