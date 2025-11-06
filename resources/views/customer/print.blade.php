<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Customer</title>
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

        <div class="no-print mb-6 text-right space-x-2">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Cetak
            </button>
            <a href="{{ route('customer.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Kembali
            </a>
        </div>

        <header class="pb-4 border-b-2 border-gray-800">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Data Customer</h1>
            <p class="text-sm text-gray-600">Laporan Customer per tanggal {{ date('d M Y') }}</p>
        </header>

        <section class="mt-8">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-3 text-left text-sm font-semibold uppercase">No.</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Nama Customer</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Perusahaan</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Alamat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($customers as $index => $customer)
                    <tr>
                        <td class="p-3 w-12 text-center">{{ $index + 1 }}</td>
                        <td class="p-3">{{ $customer->nama_customer }}</td>
                        <td class="p-3">{{ $customer->perusahaan_cust }}</td>
                        <td class="p-3">{{ $customer->alamat }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500">
                            Data customer tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <footer class="mt-12 pt-6 border-t">
            <p class="text-center text-xs text-gray-500">
                Dicetak oleh: {{ Auth::user()->name }}
            </p>
        </footer>

    </div>
</body>
</html>