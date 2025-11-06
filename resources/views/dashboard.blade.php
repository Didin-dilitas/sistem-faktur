<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-sm font-medium text-gray-500">Total Penjualan</h3>
                    <p class="mt-1 text-3xl font-semibold">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-sm font-medium text-gray-500">Total Transaksi</h3>
                    <p class="mt-1 text-3xl font-semibold">
                        {{ $totalTransactions }}
                    </p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-sm font-medium text-gray-500">Jumlah Customer</h3>
                    <p class="mt-1 text-3xl font-semibold">
                        {{ $totalCustomers }}
                    </p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-sm font-medium text-gray-500">Produk Habis Stok</h3>
                    <p class="mt-1 text-3xl font-semibold {{ $productsOutOfStock > 0 ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $productsOutOfStock }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Grafik Penjualan (7 Hari Terakhir)</h3>
                <div>
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Transaksi Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Faktur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($recentFakturs as $faktur)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $faktur->no_faktur }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $faktur->customer->nama_customer ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($faktur->tgl_faktur)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($faktur->grand_total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('penjualan.show', $faktur->no_faktur) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Ambil data dari PHP (Controller)
        const chartData = @json($chartData);
        const ctx = document.getElementById('salesChart');

        new Chart(ctx, {
            type: 'line', // Tipe diagram: garis
            data: {
                labels: chartData.labels, // Label tanggal (x-axis)
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: chartData.values, // Data penjualan (y-axis)
                    borderColor: 'rgb(59, 130, 246)', // Warna garis (biru)
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            // Format angka sebagai Rupiah
                            callback: function(value, index, values) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>