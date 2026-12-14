<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'peran' => 'admin',
        ]);

        $anggota = User::create([
            'name' => 'Andi',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('andi123'),
            'peran' => 'anggota',
        ]);

        $now = now();

        $laptopId = DB::table('peralatan')->insertGetId([
            'kode_alat' => 'ALT001',
            'nama_alat' => 'Laptop',
            'kategori' => 'Elektronik',
            'stok' => 10,
            'kondisi' => 'baik',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $proyektorId = DB::table('peralatan')->insertGetId([
            'kode_alat' => 'ALT002',
            'nama_alat' => 'Proyektor',
            'kategori' => 'Elektronik',
            'stok' => 5,
            'kondisi' => 'baik',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('peralatan')->insert([
            'kode_alat' => 'ALT003',
            'nama_alat' => 'Kamera',
            'kategori' => 'Multimedia',
            'stok' => 3,
            'kondisi' => 'rusak_ringan',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('transaksi_peminjaman')->insert([
            [
                'user_id' => $anggota->id,
                'peralatan_id' => $laptopId,
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-14',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $anggota->id,
                'peralatan_id' => $proyektorId,
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-14',
                'tanggal_kembali' => '2026-12-14',
                'status' => 'dikembalikan',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
