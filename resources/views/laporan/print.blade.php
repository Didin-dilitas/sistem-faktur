<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        body { font-family: 'Arial', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-8 bg-white shadow-lg my-10 print:shadow-none print:my-0">

        <div class="no-print mb-6 text-right space-x-2">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Cetak
            </button>
            <a href="{{ route('laporan.index', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Kembali
            </a>
        </div>

        <header class="pb-4 border-b-2 border-gray-800">
            <h1 class="text-3xl font-bold text-gray-900">Laporan Penjualan</h1>
            <h2 class="text-xl text-gray-700">Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</h2>
            <p class="text-sm text-gray-600">Dicetak pada: {{ date('d M Y, H:i') }} oleh {{ Auth::user()->name }}</p>
        </header>

        <section class="mt-8">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-3 text-left text-sm font-semibold uppercase">No.</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Tgl Faktur</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">No. Faktur</th>
                        <th class="p-3 text-left text-sm font-semibold uppercase">Customer</th>
                        <th class="p-3 text-right text-sm font-semibold uppercase">Grand Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($fakturs as $index => $faktur)
                    <tr>
                        <td class="p-3 w-12 text-center">{{ $index + 1 }}</td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($faktur->tgl_faktur)->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $faktur->no_faktur }}</td>
                        <td class="p-3">{{ $faktur->customer->nama_customer ?? 'N/A' }}</td>
                        <td class="p-3 text-right">Rp {{ number_format($faktur->grand_total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">
                            Tidak ada data penjualan pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-200 font-semibold">
                    <tr>
                        <td colspan="4" class="p-3 text-right text-gray-800">TOTAL PENJUALAN</td>
                        <td class="p-3 text-right text-gray-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </section>

    </div>
</body>
</html>