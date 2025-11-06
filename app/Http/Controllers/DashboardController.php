<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Faktur;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data untuk Info Cards
        $totalRevenue = Faktur::sum('grand_total');
        $totalTransactions = Faktur::count();
        $totalCustomers = Customer::count();
        $productsOutOfStock = Produk::where('stock', 0)->count();

        // 2. Data untuk 5 Transaksi Terakhir
        $recentFakturs = Faktur::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // 3. Data untuk Grafik Penjualan 7 Hari Terakhir
        $startDate = Carbon::now()->subDays(6); // Mulai dari 6 hari lalu
        $endDate = Carbon::now();

        // Buat koleksi semua tanggal dalam rentang 7 hari
        $dates = collect();
        $currentDate = $startDate->clone();
        while ($currentDate <= $endDate) {
            $dates->push($currentDate->clone()->format('Y-m-d'));
            $currentDate->addDay();
        }

        // Ambil data penjualan dari DB, dikelompokkan per tanggal
        $sales = Faktur::select(
            DB::raw('DATE(tgl_faktur) as date'),
            DB::raw('SUM(grand_total) as total')
        )
        ->whereBetween('tgl_faktur', [$startDate, $endDate])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->pluck('total', 'date'); // Hasilnya: ['2025-11-01' => 50000, ...]

        // Petakan data penjualan ke koleksi tanggal (isi 0 jika tidak ada penjualan)
        $chartValues = $dates->map(function ($date) use ($sales) {
            return $sales[$date] ?? 0;
        });

        // Format label untuk grafik
        $chartLabels = $dates->map(function ($date) {
            return Carbon::parse($date)->format('d M');
        });

        // Gabungkan data untuk dikirim ke view
        $chartData = [
            'labels' => $chartLabels,
            'values' => $chartValues,
        ];

        return view('dashboard', compact(
            'totalRevenue',
            'totalTransactions',
            'totalCustomers',
            'productsOutOfStock',
            'recentFakturs',
            'chartData'
        ));
    }
}