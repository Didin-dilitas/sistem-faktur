<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Customer') }}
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

            <form action="{{ route('customer.update', $customer->id_customer) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <x-input-label for="nama_customer" :value="__('Nama Customer')" />
                        <x-text-input id="nama_customer" class="block mt-1 w-full" type="text" name="nama_customer" :value="old('nama_customer', $customer->nama_customer)" required autofocus />
                    </div>

                    <div>
                        <x-input-label for="perusahaan_cust" :value="__('Nama Perusahaan Customer')" />
                        <x-text-input id="perusahaan_cust" class="block mt-1 w-full" type="text" name="perusahaan_cust" :value="old('perusahaan_cust', $customer->perusahaan_cust)" required />
                    </div>

                    <div>
                        <x-input-label for="alamat" :value="__('Alamat')" />
                        <textarea name="alamat" id="alamat" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('alamat', $customer->alamat) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('customer.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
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