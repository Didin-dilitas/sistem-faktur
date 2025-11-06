<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Produk') }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

            @if ($errors->any())
                <div class="mb-4">
                    <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('produk.update', $produk->id_produjk) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <x-input-label for="nama_produk" :value="__('Nama Produk')" />
                        <x-text-input id="nama_produk" class="block mt-1 w-full" type="text" name="nama_produk" :value="old('nama_produk', $produk->nama_produk)" required autofocus />
                    </div>

                    <div>
                        <x-input-label for="jenis" :value="__('Jenis Produk')" />
                        <x-text-input id="jenis" class="block mt-1 w-full" type="text" name="jenis" :value="old('jenis', $produk->jenis)" required />
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Harga')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $produk->price)" required step="0.01" />
                    </div>

                    <div>
                        <x-input-label for="stock" :value="__('Stock')" />
                        <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock" :value="old('stock', $produk->stock)" required step="1" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('produk.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                            Batal
                        </a>
                        <x-primary-button>
                            {{ __('Update') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>