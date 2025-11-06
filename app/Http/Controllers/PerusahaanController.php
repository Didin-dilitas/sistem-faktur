<?php

namespace App\Http\Controllers;


use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    /**
     * Tampil Daftar Perusahaan
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mulai query
        $query = Perusahaan::query();

        // Jika ada input search
        $query->when($search, function ($q) use ($search) {
            return $q->where('nama_perusahaan', 'like', "%{$search}%")
                     ->orWhere('alamat', 'like', "%{$search}%")
                     ->orWhere('no_telp', 'like', "%{$search}%");
        });

        // Ambil hasil dengan pagination
        $perusahaans = $query->latest()->paginate(5)->appends(['search' => $search]);

        return view('perusahaan.index', compact('perusahaans', 'search'));
    }

    /**
     * Tampil Form Tambah Data
     */
    public function create()
    {
        return view('perusahaan.create');
    }

    /**
     * Simpan Data perusahaan (Baru)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:15',
            'fax' => 'required|string|max:15',
        ]);

        Perusahaan::create($request->all());

        return redirect()->route('perusahaan.index')
                         ->with('success', 'Data perusahaan berhasil ditambahkan.');
    }

    /**
     * Tampil Form Ubah Data
     */
    public function edit(Perusahaan $perusahaan)
    {
        return view('perusahaan.edit', compact('perusahaan'));
    }

    /**
     * Update Data perusahaan
     */
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:15',
            'fax' => 'required|string|max:15',
        ]);

        $perusahaan->update($request->all());

        return redirect()->route('perusahaan.index')
                         ->with('success', 'Data perusahaan berhasil diubah.');
    }

    /**
     * Hapus Data perusahaan
     */
    public function destroy(Perusahaan $perusahaan)
    {
        $perusahaan->delete();

        return redirect()->route('perusahaan.index')
                         ->with('success', 'Data perusahaan berhasil dihapus.');
    }
}