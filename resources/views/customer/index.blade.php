<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Customer') }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Daftar Customer</h3>

                <div class="flex space-x-2">
                    <a href="{{ route('customer.print') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Preview / Cetak
                    </a>

                    <a href="{{ route('customer.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Tambah Data
                    </a>
                </div>
            </div>


                <div class="mb-4 mt-4">
                    <form action="{{ route('customer.index') }}" method="GET">
                        <div class="flex">
                            <x-text-input type="text" name="search" class="flex-1" 
                                        placeholder="Cari berdasarkan nama, perusahaan, atau alamat..." 
                                        value="{{ $search ?? '' }}" />
                            <x-primary-button class="ml-2">
                                {{ __('Cari') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

            @if ($message = Session::get('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ $message }}</span>
                </div>
            @endif

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Customer</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perusahaan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($customers as $key => $customer)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $customers->firstItem() + $key }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $customer->nama_customer }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $customer->perusahaan_cust }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($customer->alamat, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <form action="{{ route('customer.destroy', $customer->id_customer) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
                                    <a href="{{ route('customer.edit', $customer->id_customer) }}" class="text-indigo-600 hover:text-indigo-900">Ubah</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-4">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                Data customer belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>