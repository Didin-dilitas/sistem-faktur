<?php

namespace App\Http\Controllers;

use App\Models\Faktur;
use App\Models\Produk;
use App\Models\Customer;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Penting untuk Transaksi Database
use Illuminate\Support\Facades\Auth; // <-- Untuk mengambil data user
use Illuminate\Validation\ValidationException; // <-- Untuk error stock

class FakturController extends Controller
{
    /**
     * Tampil Daftar Penjualan (Faktur)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mulai query dengan relasi customer
        $query = Faktur::with('customer');

        $query->when($search, function ($q) use ($search) {
            // Cari di kolom faktur
            $q->where('no_faktur', 'like', "%{$search}%");
            
            // Cari di relasi customer (nama_customer)
            $q->orWhereHas('customer', function ($subQ) use ($search) {
                $subQ->where('nama_customer', 'like', "%{$search}%");
            });

            return $q;
        });

        $fakturs = $query->latest()->paginate(5)->appends(['search' => $search]);

        return view('penjualan.index', compact('fakturs', 'search'));
    }

    /**
     * Tampil Form Tambah Data Penjualan
     */
    public function create()
    {
        // Kita butuh data ini untuk dropdown di form
        $customers = Customer::orderBy('nama_customer')->get();
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
        $produks = Produk::where('stock', '>', 0)->orderBy('nama_produk')->get();

        return view('penjualan.create', compact('customers', 'perusahaans', 'produks'));
    }

    /**
     * Simpan Data Penjualan (Faktur)
     */
    public function store(Request $request)
    {
        // 1. Validasi data header
        $request->validate([
            'no_faktur' => 'required|string|unique:fakturs,no_faktur',
            'id_customer' => 'required|exists:customers,id_customer',
            'id_perusahaan' => 'required|exists:perusahaans,id_perusahaan',
            'tgl_faktur' => 'required|date',
            'due_date' => 'required|date|after_or_equal:tgl_faktur',
            'metode_bayar' => 'required|string',
            'ppn' => 'required|numeric|min:0',
            'dp' => 'required|numeric|min:0',
            // 2. Validasi data detail (items)
            'items' => 'required|array|min:1',
            'items.*.id_produjk' => 'required|exists:produks,id_produjk',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        // 3. Gunakan DB Transaction (SANGAT PENTING)
        // Ini memastikan jika ada 1 error (misal stock habis),
        // semua proses (simpan faktur & detail) akan dibatalkan.
        try {
            DB::transaction(function () use ($request) {
                $grand_total = 0;
                $itemsToSave = [];

                // 4. Loop & validasi stock
                foreach ($request->items as $item) {
                    $produk = Produk::find($item['id_produjk']);

                    // Cek stock
                    if ($produk->stock < $item['qty']) {
                        // Jika stock kurang, lempar error
                        throw ValidationException::withMessages([
                            'items' => 'Stock produk ' . $produk->nama_produk . ' tidak mencukupi (sisa: ' . $produk->stock . ').'
                        ]);
                    }

                    $subtotal = $item['qty'] * $item['price'];
                    $grand_total += $subtotal;

                    $itemsToSave[] = [
                        'id_produjk' => $item['id_produjk'],
                        'qty' => $item['qty'],
                        'price' => $item['price'], // Harga jual
                    ];
                }

                // 5. Hitung Grand Total (setelah PPN, dikurangi DP)
                $total_setelah_ppn = $grand_total + ($grand_total * ($request->ppn / 100));
                $total_final = $total_setelah_ppn - $request->dp;

                // 6. Simpan Faktur (Header)
                $faktur = Faktur::create([
                    'no_faktur' => $request->no_faktur,
                    'tgl_faktur' => $request->tgl_faktur,
                    'due_date' => $request->due_date,
                    'metode_bayar' => $request->metode_bayar,
                    'ppn' => $request->ppn,
                    'dp' => $request->dp,
                    'grand_total' => $total_final,
                    'user' => Auth::user()->name, // Simpan nama user yg login
                    'id_customer' => $request->id_customer,
                    'id_perusahaan' => $request->id_perusahaan,
                ]);

                // 7. Simpan Detail Faktur & Kurangi Stock
                foreach ($itemsToSave as $itemData) {
                    // Simpan ke detail_fakturs
                    $faktur->details()->create($itemData);

                    // Kurangi stock
                    $produk = Produk::find($itemData['id_produjk']);
                    $produk->decrement('stock', $itemData['qty']);
                }
            });
        } catch (ValidationException $e) {
            // Kembalikan ke form jika ada error validasi (stock habis)
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            // Tangkap error lainnya
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }

        // 8. Redirect jika sukses
        return redirect()->route('penjualan.index')
                         ->with('success', 'Data penjualan berhasil disimpan.');
    }

    /**
     * Tampil Halaman Cetak Faktur
     */
    public function show(Faktur $penjualan)
    {
        // $penjualan adalah route model binding, otomatis fetch faktur
        // Muat semua relasi yg dibutuhkan untuk cetak
        $faktur = $penjualan->load(['customer', 'perusahaan', 'details.produk']);

        // Buat view khusus untuk cetak
        return view('penjualan.show', compact('faktur'));
    }


    /**
     * Hapus Data Penjualan
     */
    public function destroy(Faktur $penjualan)
    {
        // $penjualan adalah faktur yg akan dihapus
        try {
            DB::transaction(function () use ($penjualan) {
                // 1. Muat relasi detail & produknya
                $faktur = $penjualan->load('details.produk');

                // 2. Kembalikan stock
                foreach ($faktur->details as $detail) {
                    // Gunakan increment untuk menambah stock kembali
                    $detail->produk->increment('stock', $detail->qty);
                }

                // 3. Hapus faktur
                // (onDelete('cascade') di migrasi akan hapus 'detail_fakturs' otomatis)
                $faktur->delete();
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }

        return redirect()->route('penjualan.index')
                         ->with('success', 'Data penjualan berhasil dihapus dan stock telah dikembalikan.');
    }

    /**
     * Method Edit/Update (Kompleks)
     * Saya skip dulu, kita fokus di create, show, delete.
     * Jika Anda ingin lanjut, kita bisa kerjakan setelah ini.
     */
    public function edit(Faktur $penjualan)
    {
    // $penjualan adalah faktur yg akan diedit (sudah di-load)
    // Kita muat relasi details beserta data produk di dalam details
    $faktur = $penjualan->load('details.produk');

    // Kita butuh data ini untuk dropdown di form
    $customers = Customer::orderBy('nama_customer')->get();
    $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
    
    // Ambil semua produk, *termasuk* yg stocknya 0 (karena mungkin sedang diedit)
    $produks = Produk::orderBy('nama_produk')->get();

    return view('penjualan.edit', compact('faktur', 'customers', 'perusahaans', 'produks'));
    }

    public function update(Request $request, Faktur $penjualan)
    {
    // $penjualan adalah faktur LAMA
    
    // 1. Validasi data header
    $request->validate([
        // no_faktur tidak divalidasi unique karena ini adalah record yg sama
        'id_customer' => 'required|exists:customers,id_customer',
        'id_perusahaan' => 'required|exists:perusahaans,id_perusahaan',
        'tgl_faktur' => 'required|date',
        'due_date' => 'required|date|after_or_equal:tgl_faktur',
        'metode_bayar' => 'required|string',
        'ppn' => 'required|numeric|min:0',
        'dp' => 'required|numeric|min:0',
        // 2. Validasi data detail (items)
        'items' => 'required|array|min:1',
        'items.*.id_produjk' => 'required|exists:produks,id_produjk',
        'items.*.qty' => 'required|integer|min:1',
        'items.*.price' => 'required|numeric|min:0',
    ]);

    // 3. Gunakan DB Transaction
    try {
        DB::transaction(function () use ($request, $penjualan) {
            
            // === BAGIAN A: KEMBALIKAN STOCK LAMA ===
            // Muat relasi detail & produknya
            $fakturLama = $penjualan->load('details.produk');
            foreach ($fakturLama->details as $detail) {
                // Gunakan increment untuk menambah stock kembali
                // Pastikan produk masih ada sebelum increment
                if ($detail->produk) {
                    $detail->produk->increment('stock', $detail->qty);
                }
            }
            
            // Hapus detail faktur yg lama
            $penjualan->details()->delete();

            // === BAGIAN B: PROSES DATA BARU ===
            $grand_total = 0;
            $itemsToSave = [];

            // 4. Loop & validasi stock baru
            foreach ($request->items as $item) {
                $produk = Produk::find($item['id_produjk']);
                
                // Cek stock
                if ($produk->stock < $item['qty']) {
                    // Jika stock kurang, lempar error
                    throw ValidationException::withMessages([
                        'items' => 'Stock produk ' . $produk->nama_produk . ' tidak mencukupi (sisa: ' . $produk->stock . ').'
                    ]);
                }
                
                $subtotal = $item['qty'] * $item['price'];
                $grand_total += $subtotal;

                $itemsToSave[] = [
                    'id_produjk' => $item['id_produjk'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                ];
            }

            // 5. Hitung Grand Total baru
            $total_setelah_ppn = $grand_total + ($grand_total * ($request->ppn / 100));
            $total_final = $total_setelah_ppn - $request->dp;

            // 6. Update Faktur (Header)
            $penjualan->update([
                // no_faktur tidak diupdate
                'tgl_faktur' => $request->tgl_faktur,
                'due_date' => $request->due_date,
                'metode_bayar' => $request->metode_bayar,
                'ppn' => $request->ppn,
                'dp' => $request->dp,
                'grand_total' => $total_final,
                'user' => Auth::user()->name,
                'id_customer' => $request->id_customer,
                'id_perusahaan' => $request->id_perusahaan,
            ]);

            // 7. Simpan Detail Faktur baru & Kurangi Stock lagi
            foreach ($itemsToSave as $itemData) {
                // Simpan ke detail_fakturs
                $penjualan->details()->create($itemData);

                // Kurangi stock
                Produk::find($itemData['id_produjk'])->decrement('stock', $itemData['qty']);
            }
        });
    } catch (ValidationException $e) {
        // Kembalikan ke form jika ada error validasi (stock habis)
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        // Tangkap error lainnya
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
    }

    // 8. Redirect jika sukses
    return redirect()->route('penjualan.index')
                     ->with('success', 'Data penjualan berhasil diubah.');
    }
}