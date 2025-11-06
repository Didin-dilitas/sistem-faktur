<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faktur;
use Carbon\Carbon; // <-- Kita butuh Carbon untuk mengelola tanggal

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan dengan filter tanggal
     */
    public function index(Request $request)
    {
        // Tetapkan tanggal default: Awal bulan ini dan Akhir bulan ini
        $defaultMulai = Carbon::now()->startOfMonth()->format('Y-m-d');
        $defaultSelesai = Carbon::now()->endOfMonth()->format('Y-m-d');

        // Ambil input tanggal, atau gunakan default jika tidak ada
        $tanggalMulai = $request->input('tanggal_mulai', $defaultMulai);
        $tanggalSelesai = $request->input('tanggal_selesai', $defaultSelesai);

        // Mulai query
        $query = Faktur::with('customer')
                       ->whereBetween('tgl_faktur', [$tanggalMulai, $tanggalSelesai]);

        // Ambil data total SEBELUM pagination
        // Kita clone query agar query aslinya tidak terpengaruh
        $totalPenjualan = (clone $query)->sum('grand_total');
        $totalTransaksi = (clone $query)->count();

        // Ambil data untuk tabel dengan pagination
        $fakturs = $query->latest('tgl_faktur')
                         ->paginate(10)
                         // appends() agar filter tanggal tetap ada saat pindah halaman
                         ->appends($request->query());

        return view('laporan.index', compact(
            'fakturs', 
            'totalPenjualan', 
            'totalTransaksi', 
            'tanggalMulai', 
            'tanggalSelesai'
        ));
    }

    /**
     * Tampilkan halaman cetak untuk laporan
     */
    public function print(Request $request)
    {
        // Logika filternya sama dengan method index
        $defaultMulai = Carbon::now()->startOfMonth()->format('Y-m-d');
        $defaultSelesai = Carbon::now()->endOfMonth()->format('Y-m-d');
        $tanggalMulai = $request->input('tanggal_mulai', $defaultMulai);
        $tanggalSelesai = $request->input('tanggal_selesai', $defaultSelesai);

        $query = Faktur::with('customer')
                       ->whereBetween('tgl_faktur', [$tanggalMulai, $tanggalSelesai]);

        // Ambil SEMUA data (tanpa pagination) untuk dicetak
        $fakturs = $query->latest('tgl_faktur')->get();

        // Hitung total
        $totalPenjualan = $fakturs->sum('grand_total');

        return view('laporan.print', compact(
            'fakturs', 
            'totalPenjualan', 
            'tanggalMulai', 
            'tanggalSelesai'
        ));
    }
}