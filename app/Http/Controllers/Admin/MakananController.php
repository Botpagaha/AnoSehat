<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Makanan;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function index(Request $request)
    {
        $query = Makanan::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $makanans  = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Makanan::distinct()->pluck('kategori')->filter()->sort()->values();

        return view('admin.makanan.index', compact('makanans', 'kategoris'));
    }

    public function create()
    {
        return view('admin.makanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'kalori'      => 'required|numeric|min:0',
            'protein'     => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'lemak'       => 'required|numeric|min:0',
            'serat'       => 'required|numeric|min:0',
            'keterangan'  => 'nullable|string',
        ]);

        Makanan::create($validated);

        return redirect()->route('admin.makanan.index')
            ->with('success', 'Makanan "' . $validated['nama'] . '" berhasil ditambahkan.');
    }

    public function show(Makanan $makanan)
    {
        return view('admin.makanan.show', compact('makanan'));
    }

    public function edit(Makanan $makanan)
    {
        return view('admin.makanan.edit', compact('makanan'));
    }

    public function update(Request $request, Makanan $makanan)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'kalori'      => 'required|numeric|min:0',
            'protein'     => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'lemak'       => 'required|numeric|min:0',
            'serat'       => 'required|numeric|min:0',
            'keterangan'  => 'nullable|string',
        ]);

        $makanan->update($validated);

        return redirect()->route('admin.makanan.index')
            ->with('success', 'Makanan "' . $makanan->nama . '" berhasil diperbarui.');
    }

    public function destroy(Makanan $makanan)
    {
        $nama = $makanan->nama;
        $makanan->delete();

        return redirect()->route('admin.makanan.index')
            ->with('success', 'Makanan "' . $nama . '" berhasil dihapus.');
    }
}
