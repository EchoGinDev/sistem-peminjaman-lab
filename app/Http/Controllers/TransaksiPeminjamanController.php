<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiPeminjamanController extends Controller
{
    public function index()
    {
        $query = TransaksiPeminjaman::with(['user', 'peralatan'])->latest();

        // Otorisasi kepemilikan data: anggota hanya melihat transaksi miliknya sendiri
        if (Auth::user()->peran !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $transaksi = $query->get();

        return view('peminjaman.index', compact('transaksi'));
    }

    public function create()
    {
        $peralatan = Peralatan::where('stok', '>', 0)->orderBy('nama_alat')->get();

        return view('peminjaman.create', compact('peralatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peralatan_id' => 'required|exists:peralatan,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($validated, &$errorMessage) {
            $peralatan = Peralatan::lockForUpdate()->findOrFail($validated['peralatan_id']);

            // Integritas stok: pastikan jumlah pinjam tidak melebihi stok tersedia
            if ($peralatan->stok < $validated['jumlah']) {
                $errorMessage = 'Stok peralatan tidak mencukupi. Stok tersedia: ' . $peralatan->stok;
                return;
            }

            // Kurangi stok peralatan
            $peralatan->decrement('stok', $validated['jumlah']);

            // Simpan transaksi peminjaman
            TransaksiPeminjaman::create([
                'user_id' => Auth::id(),
                'peralatan_id' => $peralatan->id,
                'jumlah' => $validated['jumlah'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
        });

        if ($errorMessage) {
            return back()->withInput()->withErrors(['jumlah' => $errorMessage]);
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat dan stok peralatan telah dikurangi.');
    }

    public function show(TransaksiPeminjaman $peminjaman)
    {
        // Otorisasi kepemilikan data
        if (Auth::user()->peran !== 'admin' && $peminjaman->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses transaksi peminjaman milik pengguna lain.');
        }

        $peminjaman->load(['user', 'peralatan']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function kembalikan(TransaksiPeminjaman $peminjaman)
    {
        // Otorisasi kepemilikan data
        if (Auth::user()->peran !== 'admin' && $peminjaman->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah transaksi peminjaman milik pengguna lain.');
        }

        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Peralatan pada transaksi ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            // Integritas stok: kembalikan stok peralatan
            $peminjaman->peralatan()->increment('stok', $peminjaman->jumlah);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peralatan berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function destroy(TransaksiPeminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            // Jika transaksi dihapus saat masih dipinjam, kembalikan stoknya terlebih dahulu
            if ($peminjaman->status === 'dipinjam') {
                $peminjaman->peralatan()->increment('stok', $peminjaman->jumlah);
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }
}
