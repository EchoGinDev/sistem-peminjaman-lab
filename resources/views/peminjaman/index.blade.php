<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ Auth::user()->peran === 'admin' ? 'Semua Transaksi Peminjaman' : 'Transaksi Peminjaman Saya' }}
            </h2>
            <a href="{{ route('peminjaman.create') }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                + Pinjam Peralatan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-md text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2 text-left">ID</th>
                            <th class="border px-3 py-2 text-left">Peminjam</th>
                            <th class="border px-3 py-2 text-left">Peralatan</th>
                            <th class="border px-3 py-2 text-center">Jumlah</th>
                            <th class="border px-3 py-2 text-center">Tanggal Pinjam</th>
                            <th class="border px-3 py-2 text-center">Tanggal Kembali</th>
                            <th class="border px-3 py-2 text-center">Status</th>
                            <th class="border px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td class="border px-3 py-2">{{ $item->id }}</td>
                                <td class="border px-3 py-2">{{ $item->user->name }}</td>
                                <td class="border px-3 py-2">{{ $item->peralatan->kode_alat }} - {{ $item->peralatan->nama_alat }}</td>
                                <td class="border px-3 py-2 text-center">{{ $item->jumlah }}</td>
                                <td class="border px-3 py-2 text-center">{{ $item->tanggal_pinjam }}</td>
                                <td class="border px-3 py-2 text-center">{{ $item->tanggal_kembali ?? '-' }}</td>
                                <td class="border px-3 py-2 text-center">
                                    <span class="px-2 py-1 rounded text-xs {{ $item->status === 'dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="border px-3 py-2 text-center space-x-2">
                                    <a href="{{ route('peminjaman.show', $item) }}" class="text-blue-600 hover:underline">Detail</a>

                                    @if ($item->status === 'dipinjam')
                                        <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Konfirmasi pengembalian peralatan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:underline">Kembalikan</button>
                                        </form>
                                    @endif

                                    @if (Auth::user()->peran === 'admin')
                                        <form action="{{ route('peminjaman.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border px-3 py-4 text-center text-gray-500">Belum ada transaksi peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
