<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Peralatan Laboratorium') }}
            </h2>
            @if (Auth::user()->peran === 'admin')
                <a href="{{ route('peralatan.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                    + Tambah Peralatan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2 text-left">Kode Alat</th>
                            <th class="border px-3 py-2 text-left">Nama Alat</th>
                            <th class="border px-3 py-2 text-left">Kategori</th>
                            <th class="border px-3 py-2 text-center">Stok</th>
                            <th class="border px-3 py-2 text-center">Kondisi</th>
                            @if (Auth::user()->peran === 'admin')
                                <th class="border px-3 py-2 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peralatan as $item)
                            <tr>
                                <td class="border px-3 py-2">{{ $item->kode_alat }}</td>
                                <td class="border px-3 py-2">{{ $item->nama_alat }}</td>
                                <td class="border px-3 py-2">{{ $item->kategori }}</td>
                                <td class="border px-3 py-2 text-center font-semibold">{{ $item->stok }}</td>
                                <td class="border px-3 py-2 text-center">
                                    <span class="px-2 py-1 rounded text-xs {{ $item->kondisi === 'baik' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $item->kondisi }}
                                    </span>
                                </td>
                                @if (Auth::user()->peran === 'admin')
                                    <td class="border px-3 py-2 text-center">
                                        <a href="{{ route('peralatan.edit', $item) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                                        <form action="{{ route('peralatan.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus peralatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border px-3 py-4 text-center text-gray-500">Belum ada data peralatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
