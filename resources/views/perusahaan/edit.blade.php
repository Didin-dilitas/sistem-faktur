<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Perusahaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

                    <form action="{{ route('perusahaan.update', $perusahaan->id_perusahaan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="nama_perusahaan" :value="__('Nama Perusahaan')" />
                                <x-text-input id="nama_perusahaan" class="block mt-1 w-full" type="text" name="nama_perusahaan" :value="old('nama_perusahaan', $perusahaan->nama_perusahaan)" required autofocus />
                            </div>

                            <div>
                                <x-input-label for="no_telp" :value="__('No. Telepon')" />
                                <x-text-input id="no_telp" class="block mt-1 w-full" type="text" name="no_telp" :value="old('no_telp', $perusahaan->no_telp)" required />
                            </div>

                            <div>
                                <x-input-label for="fax" :value="__('Fax')" />
                                <x-text-input id="fax" class="block mt-1 w-full" type="text" name="fax" :value="old('fax', $perusahaan->fax)" required />
                            </div>

                            <div>
                                <x-input-label for="alamat" :value="__('Alamat')" />
                                <textarea name="alamat" id="alamat" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('alamat', $perusahaan->alamat) }}</textarea>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('perusahaan.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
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
        </div>
    </div>
</x-app-layout>