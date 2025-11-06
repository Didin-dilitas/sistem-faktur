<div class="w-64 h-full bg-white dark:bg-gray-800 shadow-md p-4 space-y-2">
    <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Menu Utama</h2>
    
    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Beranda') }}
    </x-sidebar-link>

    <h3 class="text-md font-semibold text-gray-600 dark:text-gray-300 pt-4">Data Master</h3>
    <x-sidebar-link :href="route('perusahaan.index')" :active="request()->routeIs('perusahaan.*')">
        {{ __('Kelola Data Perusahaan') }}
    </x-sidebar-link>
    
    <x-sidebar-link :href="route('customer.index')" :active="request()->routeIs('customer.*')">
        {{ __('Kelola Data Customer') }}
    </x-sidebar-link>
    
    <x-sidebar-link :href="route('produk.index')" :active="request()->routeIs('produk.*')">
        {{ __('Kelola Data Produk') }}
    </x-sidebar-link>

    <h3 class="text-md font-semibold text-gray-600 dark:text-gray-300 pt-4">Transaksi</h3>
    <x-sidebar-link :href="route('penjualan.index')" :active="request()->routeIs('penjualan.*')">
        {{ __('Kelola Data Penjualan') }}
    </x-sidebar-link>

    <h3 class="text-md font-semibold text-gray-600 dark:text-gray-300 pt-4">Laporan</h3>
    <x-sidebar-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
        {{ __('Laporan Penjualan') }}
    </x-sidebar-link>
</div>