<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Penjualan') }}
        </h2>
    </x-slot>

    <div x-data="invoiceForm()" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                    <ul class="mt-3 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('penjualan.update', $faktur->no_faktur) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Data Faktur</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <x-input-label for="no_faktur" :value="__('No. Faktur (Read-only)')" />
                        <x-text-input id="no_faktur" class="block mt-1 w-full bg-gray-100" type="text" name="no_faktur" :value="old('no_faktur', $faktur->no_faktur)" required readonly />
                    </div>
                    <div>
                        <x-input-label for="tgl_faktur" :value="__('Tgl. Faktur')" />
                        <x-text-input id="tgl_faktur" class="block mt-1 w-full" type="date" name="tgl_faktur" :value="old('tgl_faktur', $faktur->tgl_faktur)" required />
                    </div>
                    <div>
                        <x-input-label for="due_date" :value="__('Tgl. Jatuh Tempo')" />
                        <x-text-input id="due_date" class="block mt-1 w-full" type="date" name="due_date" :value="old('due_date', $faktur->due_date)" required />
                    </div>
                    <div>
                        <x-input-label for="id_customer" :value="__('Customer')" />
                        <select name="id_customer" id="id_customer" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Pilih Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id_customer }}" {{ old('id_customer', $faktur->id_customer) == $customer->id_customer ? 'selected' : '' }}>
                                    {{ $customer->nama_customer }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="id_perusahaan" :value="__('Perusahaan (Penjual)')" />
                        <select name="id_perusahaan" id="id_perusahaan" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Pilih Perusahaan</option>
                            @foreach($perusahaans as $perusahaan)
                                <option value="{{ $perusahaan->id_perusahaan }}" {{ old('id_perusahaan', $faktur->id_perusahaan) == $perusahaan->id_perusahaan ? 'selected' : '' }}>
                                    {{ $perusahaan->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="metode_bayar" :value="__('Metode Bayar')" />
                        <select name="metode_bayar" id="metode_bayar" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="Cash" {{ old('metode_bayar', $faktur->metode_bayar) == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Transfer" {{ old('metode_bayar', $faktur->metode_bayar) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="Kredit" {{ old('metode_bayar', $faktur->metode_bayar) == 'Kredit' ? 'selected' : '' }}>Kredit</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-lg font-semibold mt-6 mb-4 border-b pb-2">Detail Item</h3>
                
                <div class="flex space-x-4 mb-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <x-input-label for="selected_produk" :value="__('Pilih Produk')" />
                        <select x-model="selectedProdukId" id="selected_produk" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id_produjk }}" data-price="{{ $produk->price }}" data-stock="{{ $produk->stock }}">{{ $produk->nama_produk }} (Stock: {{ $produk->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-32">
                        <x-input-label for="item_qty" :value="__('Qty')" />
                        <x-text-input id="item_qty" class="block mt-1 w-full" type="number" x-model.number="itemQty" min="1" />
                    </div>
                    <div class="flex-shrink-0 self-end">
                        <button type="button" @click="addItem()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tambah</button>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <template x-if="items.length === 0">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada item ditambahkan.</td>
                            </tr>
                        </template>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td class="px-6 py-4" x-text="item.name"></td>
                                <td class="px-6 py-4" x-text="item.qty"></td>
                                <td class="px-6 py-4" x-text="formatCurrency(item.price)"></td>
                                <td class="px-6 py-4" x-text="formatCurrency(item.qty * item.price)"></td>
                                <td class="px-6 py-4">
                                    <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900">Hapus</button>
                                    
                                    <input type="hidden" :name="'items[' + index + '][id_produjk]'" :value="item.id">
                                    <input type="hidden" :name="'items[' + index + '][qty]'" :value="item.qty">
                                    <input type="hidden" :name="'items[' + index + '][price]'" :value="item.price">
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <h3 class="text-lg font-semibold mt-6 mb-4 border-b pb-2">Total</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <x-input-label for="ppn" :value="__('PPN (%)')" />
                        <x-text-input id="ppn" class="block mt-1 w-full" type="number" name="ppn" x-model.number="ppn" step="0.01" />
                    </div>
                    <div>
                        <x-input-label for="dp" :value="__('DP (Uang Muka)')" />
                        <x-text-input id="dp" class="block mt-1 w-full" type="number" name="dp" x-model.number="dp" step="0.01" />
                    </div>
                    <div class="space-y-2 p-4 bg-gray-100 rounded-lg">
                        <div class="flex justify-between font-medium">
                            <span>Subtotal:</span>
                            <span x-text="formatCurrency(subtotal)"></span>
                        </div>
                        <div class="flex justify-between font-medium">
                            <span>PPN (<span x-text="ppn"></span>%):</span>
                            <span x-text="formatCurrency(totalPpn)"></span>
                        </div>
                        <hr>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span x-text="formatCurrency(totalSetelahPpn)"></span>
                        </div>
                        <div class="flex justify-between font-medium">
                            <span>DP:</span>
                            <span x-text="'- ' + formatCurrency(dp)"></span>
                        </div>
                        <hr>
                        <div class="flex justify-between font-bold text-xl text-blue-600">
                            <span>GRAND TOTAL:</span>
                            <span x-text="formatCurrency(grandTotal)"></span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <a href="{{ route('penjualan.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                        Batal
                    </a>
                    <x-primary-button>
                        {{ __('Update Transaksi') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Definisikan data produk
        const PRODUK_DATA = {!! json_encode($produks->mapWithKeys(function ($produk) {
                return [
                    $produk->id_produjk => [
                        'name' => $produk->nama_produk,
                        'price' => $produk->price,
                        'stock' => $produk->stock
                    ]
                ];
            })) !!};

        function invoiceForm() {
            return {
                // Ambil dari variabel yang sudah di-render PHP
                produks: PRODUK_DATA,
                
                // State untuk form tambah item
                selectedProdukId: '',
                itemQty: 1,
                
                // --- INI ADALAH BAGIAN UTAMA EDIT ---
                // Isi items, ppn, dan dp dengan data lama dari controller
                items: {!! json_encode($faktur->details->map(function ($detail) use ($produks) {
                    $produk = $produks->firstWhere('id_produjk', $detail->id_produjk);
                    // Hitung stok "asli" (Stok saat ini + stok yg dulu dibeli)
                    $stokTersedia = $produk ? $produk->stock + $detail->qty : $detail->qty;
                    
                    return [
                        'id' => $detail->id_produjk,
                        'name' => $detail->produk->nama_produk ?? 'Produk Dihapus',
                        'price' => (float) $detail->price,
                        'qty' => $detail->qty,
                        'stock' => $stokTersedia // Ini adalah stok asli SEBELUM transaksi ini
                    ];
                })) !!},
                
                ppn: {{ old('ppn', $faktur->ppn) }},
                dp: {{ old('dp', $faktur->dp) }},
                // --- AKHIR BAGIAN EDIT ---

                // Computed properties (getter)
                get subtotal() {
                    return this.items.reduce((acc, item) => acc + (item.qty * item.price), 0);
                },
                get totalPpn() {
                    return this.subtotal * (this.ppn / 100);
                },
                get totalSetelahPpn() {
                    return this.subtotal + this.totalPpn;
                },
                get grandTotal() {
                    return this.totalSetelahPpn - this.dp;
                },
                
                // Methods
                addItem() {
                    if (!this.selectedProdukId || this.itemQty <= 0) {
                        alert('Silakan pilih produk dan masukkan Qty yang valid.');
                        return;
                    }
                    
                    // Gunakan data stok dari PRODUK_DATA (stok real-time)
                    const produk = this.produks[this.selectedProdukId];
                    if (!produk) {
                        alert('Produk tidak ditemukan. Silakan refresh halaman.');
                        return;
                    }

                    // Cek stok real-time
                    if (this.itemQty > produk.stock) {
                        alert('Stock tidak mencukupi. Sisa stock: ' + produk.stock);
                        return;
                    }

                    // Cek jika item sudah ada di list
                    const existingItem = this.items.find(i => i.id == this.selectedProdukId);
                    if (existingItem) {
                        // Cek stok lagi
                        // Stok asli (item.stock) - qty baru (existingItem.qty + this.itemQty)
                        // Kita gunakan stok real-time saja
                        let newQty = existingItem.qty + this.itemQty;
                        if (newQty > produk.stock) {
                            alert('Stock tidak mencukupi. Anda sudah menambahkan ' + existingItem.qty + '. Sisa stock: ' + produk.stock);
                            return;
                        }
                        // Update qty
                        existingItem.qty = newQty;
                    } else {
                        // Tambah item baru
                        this.items.push({
                            id: this.selectedProdukId,
                            name: produk.name,
                            price: produk.price,
                            qty: this.itemQty,
                            stock: produk.stock // Simpan stok real-time saat ditambahkan
                        });
                    }
                    
                    // Reset form
                    this.selectedProdukId = '';
                    this.itemQty = 1;
                },
                
                removeItem(index) {
                    this.items.splice(index, 1);
                },
                
                formatCurrency(value) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
                }
            }
        }
    </script>
</x-app-layout>