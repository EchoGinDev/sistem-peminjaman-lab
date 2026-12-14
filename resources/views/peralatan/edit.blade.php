<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Peralatan Laboratorium') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peralatan.update', $peralatan) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Alat</label>
                        <input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('kode_alat') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Alat</label>
                        <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('nama_alat') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('kategori') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $peralatan->stok) }}" min="0" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('stok') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                        <select name="kondisi" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="baik" {{ old('kondisi', $peralatan->kondisi) === 'baik' ? 'selected' : '' }}>baik</option>
                            <option value="rusak_ringan" {{ old('kondisi', $peralatan->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
                        </select>
                        @error('kondisi') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('peralatan.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
