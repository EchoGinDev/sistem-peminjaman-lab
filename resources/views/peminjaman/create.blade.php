<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Form Peminjaman Peralatan') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Peralatan</label>
                        <select name="peralatan_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">-- Pilih Peralatan --</option>
                            @foreach ($peralatan as $item)
                                <option value="{{ $item->id }}" {{ old('peralatan_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->kode_alat }} - {{ $item->nama_alat }} (Stok tersedia: {{ $item->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('peralatan_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jumlah Pinjam</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('jumlah') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        @error('tanggal_pinjam') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                            Simpan Peminjaman
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
