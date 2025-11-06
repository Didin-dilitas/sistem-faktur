<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur {{ $faktur->no_faktur }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            /* Sembunyikan tombol print saat di-print */
            .no-print {
                display: none;
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        body {
            font-family: 'Arial', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-8 bg-white shadow-lg my-10 print:shadow-none print:my-0">

        <div class="no-print mb-6 text-right">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Cetak Faktur
            </button>
            <a href="{{ route('penjualan.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 ml-2">
                Kembali
            </a>
        </div>

        <header class="flex justify-between items-center pb-6 border-b-2 border-gray-800">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">FAKTUR</h1>
                <h2 class="text-xl text-gray-700">INVOICE</h2>
            </div>
            <div class="text-right">
                <h3 class="text-2xl font-semibold">{{ $faktur->perusahaan->nama_perusahaan }}</h3>
                <p class="text-sm text-gray-600">{{ $faktur->perusahaan->alamat }}</p>
                <p class="text-sm text-gray-600">Telp: {{ $faktur->perusahaan->no_telp }} | Fax: {{ $faktur->perusahaan->fax }}</p>
            </div>
        </header>

        <section class="mt-6 grid grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-gray-800 mb-2">Ditagihkan Kepada (Bill To):</h4>
                <p class="font-bold text-gray-900">{{ $faktur->customer->nama_customer }}</p>
                <p class="text-sm text-gray-600">{{ $faktur->customer->perusahaan_cust }}</p>
                <p class="text-sm text-gray-600">{{ $faktur->customer->alamat }}</p>
            </div>
            <div class="text-right">
                <div class="grid grid-cols-2">
                    <span class="font-semibold text-gray-800">No. Faktur:</span>
                    <span class="text-gray-700">{{ $faktur->no_faktur }}</span>

                    <span class="font-semibold text-gray-800">Tgl. Faktur:</span>
                    <span class="text-gray-700">{{ \Carbon\Carbon::parse($faktur->tgl_faktur)->format('d M Y') }}</span>

                    <span class="font-semibold text-gray-800">Jatuh Tempo:</span>
                    <span class="text-gray-700">{{ \Carbon\Carbon::parse($faktur->due_date)->format('d M Y') }}</span>

                    <span class="font-semibold text-gray-800">Metode Bayar:</span>
                    <span class="text-gray-700">{{ $faktur->metode_bayar }}</span>
                </div>
            </div>
        </section>

        <section class="mt-8">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-3 text-left text-sm font-semibold uppercase">No.</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Nama Produk</th>
                        <th class="p-3 text-center text-sm font-semibold uppercase">Qty</th>
                        <th class="p-3 text-right text-sm font-semibold uppercase">Harga Satuan</th>
                        <th class="p-3 text-right text-sm font-semibold uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $subtotal = 0; @endphp
                    @foreach($faktur->details as $index => $detail)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td class="p-3">{{ $detail->produk->nama_produk }}</td>
                        <td class="p-3 text-center">{{ $detail->qty }}</td>
                        <td class="p-3 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="p-3 text-right">Rp {{ number_format($detail->qty * $detail->price, 0, ',', '.') }}</td>
                    </tr>
                    @php $subtotal += $detail->qty * $detail->price; @endphp
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="mt-6 flex justify-end">
            <div class="w-full md:w-1/2 lg:w-1/3 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-800">Subtotal:</span>
                    <span class="text-gray-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                @php $total_ppn = $subtotal * ($faktur->ppn / 100); @endphp
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-800">PPN ({{ $faktur->ppn }}%):</span>
                    <span class="text-gray-700">Rp {{ number_format($total_ppn, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-800">DP (Uang Muka):</span>
                    <span class="text-gray-700">- Rp {{ number_format($faktur->dp, 0, ',', '.') }}</span>
                </div>
                <hr class="border-t-2 border-gray-800 my-2">
                <div class="flex justify-between font-bold text-lg text-gray-900">
                    <span>GRAND TOTAL:</span>
                    <span>Rp {{ number_format($faktur->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        <footer class="mt-12 pt-6 border-t">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-700">Disiapkan oleh,</p>
                    <div class="h-16"></div> <p class="font-semibold text-gray-900">( {{ Auth::user()->name }} )</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-700">Diterima oleh,</p>
                    <div class="h-16"></div> <p class="font-semibold text-gray-900">( {{ $faktur->customer->nama_customer }} )</p>
                </div>
            </div>
            <p class="text-center text-xs text-gray-500 mt-8">
                Terima kasih atas bisnis Anda.
            </p>
        </footer>

    </div>
</body>
</html>