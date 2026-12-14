<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Transaksi Peminjaman #') . $peminjaman->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Peminjam:</strong> {{ $peminjaman->user->name }} ({{ $peminjaman->user->email }})</p>
                <p><strong>Peralatan:</strong> {{ $peminjaman->peralatan->kode_alat }} - {{ $peminjaman->peralatan->nama_alat }}</p>
                <p><strong>Jumlah:</strong> {{ $peminjaman->jumlah }}</p>
                <p><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}</p>
                <p><strong>Tanggal Kembali:</strong> {{ $peminjaman->tanggal_kembali ?? '-' }}</p>
                <p><strong>Status:</strong> {{ $peminjaman->status }}</p>

                <div class="pt-4">
                    <a href="{{ route('peminjaman.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
