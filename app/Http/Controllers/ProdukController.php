<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Tampil Daftar Produk
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Produk::query();

        $query->when($search, function ($q) use ($search) {
            return $q->where('nama_produk', 'like', "%{$search}%")
                     ->orWhere('jenis', 'like', "%{$search}%");
        });

        $produks = $query->latest()->paginate(5)->appends(['search' => $search]);

        return view('produk.index', compact('produks', 'search'));
    }

    /**
     * Tampil Form Tambah Data
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * Simpan Data produk (Baru)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'jenis' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
                         ->with('success', 'Data produk berhasil ditambahkan.');
    }

    /**
     * Tampil Form Ubah Data
     */
    public function edit(Produk $produk)
    {
        // 'Produk $produk' otomatis menemukan berdasarkan 'id_produjk'
        return view('produk.edit', compact('produk'));
    }

    /**
     * Update Data produk
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'jenis' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')
                         ->with('success', 'Data produk berhasil diubah.');
    }

    /**
     * Hapus Data produk
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
                         ->with('success', 'Data produk berhasil dihapus.');
    }
}