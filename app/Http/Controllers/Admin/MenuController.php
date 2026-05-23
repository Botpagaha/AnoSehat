<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Makanan;
use App\Models\Menu;
use App\Models\MenuDetail;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::withCount('details');

        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('waktu_makan')) {
            $query->where('waktu_makan', $request->waktu_makan);
        }

        $menus = $query->latest()->paginate(10)->withQueryString();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'waktu_makan' => 'required|in:sarapan,makan_siang,makan_malam,snack',
            'deskripsi'   => 'nullable|string',
        ]);

        $menu = Menu::create($validated);

        return redirect()->route('admin.menu.show', $menu)
            ->with('success', 'Menu "' . $menu->nama_menu . '" berhasil dibuat. Sekarang tambahkan bahan makanan.');
    }

    public function show(Menu $menu)
    {
        $menu->load('details.makanan');
        $makanans = Makanan::orderBy('nama')->get();

        return view('admin.menu.show', compact('menu', 'makanans'));
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'waktu_makan' => 'required|in:sarapan,makan_siang,makan_malam,snack',
            'deskripsi'   => 'nullable|string',
        ]);

        $menu->update($validated);

        return redirect()->route('admin.menu.show', $menu)
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $nama = $menu->nama_menu;
        $menu->details()->delete();
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus.');
    }

    // ─── Kelola Bahan ────────────────────────────────────────────

    public function tambahBahan(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'makanan_id' => 'required|exists:makanans,id',
            'porsi'      => 'required|numeric|min:1',
            'satuan'     => 'required|string|max:50',
        ]);

        // Cegah duplikat bahan dalam satu menu
        $sudahAda = MenuDetail::where('menu_id', $menu->id)
            ->where('makanan_id', $validated['makanan_id'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Bahan ini sudah ada dalam menu. Hapus dulu jika ingin mengganti porsi.');
        }

        MenuDetail::create([
            'menu_id'    => $menu->id,
            'makanan_id' => $validated['makanan_id'],
            'porsi'      => $validated['porsi'],
            'satuan'     => $validated['satuan'],
            // kalori_porsi dll dihitung otomatis oleh MenuDetail::booted()
        ]);

        return back()->with('success', 'Bahan berhasil ditambahkan. Total kalori diperbarui otomatis.');
    }

    public function hapusBahan(Menu $menu, MenuDetail $detail)
    {
        abort_if($detail->menu_id !== $menu->id, 403);

        $detail->delete();

        return back()->with('success', 'Bahan berhasil dihapus dari menu.');
    }
}
