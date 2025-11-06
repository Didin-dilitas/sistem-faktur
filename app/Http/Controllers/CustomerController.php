<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Tampil Daftar Customer
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Customer::query();

        $query->when($search, function ($q) use ($search) {
            return $q->where('nama_customer', 'like', "%{$search}%")
                     ->orWhere('perusahaan_cust', 'like', "%{$search}%")
                     ->orWhere('alamat', 'like', "%{$search}%");
        });

        $customers = $query->latest()->paginate(5)->appends(['search' => $search]);

        return view('customer.index', compact('customers', 'search'));
    }

    /**
     * Tampil Form Tambah Data
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Simpan Data customer (Baru)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'perusahaan_cust' => 'required|string|max:255', // Sesuai LRS b.jpeg
            'alamat' => 'required|string',
        ]);

        Customer::create($request->all());

        return redirect()->route('customer.index')
                         ->with('success', 'Data customer berhasil ditambahkan.');
    }

    /**
     * Tampil Form Ubah Data
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update Data customer
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'perusahaan_cust' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        $customer->update($request->all());

        return redirect()->route('customer.index')
                         ->with('success', 'Data customer berhasil diubah.');
    }

    /**
     * Hapus Data customer
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customer.index')
                         ->with('success', 'Data customer berhasil dihapus.');
    }

    public function print()
    {
        // Ambil SEMUA customer, urutkan berdasarkan nama
        $customers = Customer::orderBy('nama_customer')->get();
        
        // Buat view khusus untuk cetak
        return view('customer.print', compact('customers'));
    }

}