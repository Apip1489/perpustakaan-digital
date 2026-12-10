<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\EksemplarBuku;
use App\Models\Member;
use App\Models\Publisher;
use App\Models\RakBuku;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole   = Role::firstOrCreate(['role' => 'Admin']);
        $petugasRole = Role::firstOrCreate(['role' => 'Petugas']);
        $anggotaRole = Role::firstOrCreate(['role' => 'Anggota']);

        // 1. Akun Admin
        User::firstOrCreate(['email' => 'admin@perpus.test'], [
            'nama'     => 'Administrator Perpustakaan',
            'password' => Hash::make('password123'),
            'status'   => 'active',
            'role_id'  => $adminRole->id,
        ]);

        // 2. Akun Petugas
        User::firstOrCreate(['email' => 'petugas@perpus.test'], [
            'nama'     => 'Petugas Sirkulasi',
            'password' => Hash::make('password123'),
            'status'   => 'active',
            'role_id'  => $petugasRole->id,
        ]);

        // 3. Akun Anggota + Profil Member
        $anggotaUser = User::firstOrCreate(['email' => 'anggota@perpus.test'], [
            'nama'     => 'Budi Santoso',
            'password' => Hash::make('password123'),
            'status'   => 'active',
            'role_id'  => $anggotaRole->id,
        ]);

        Member::firstOrCreate(['user_id' => $anggotaUser->id], [
            'nomor_kartu_anggota' => 'ANG-2026-0001',
            'limit_pinjam_buku'   => 3,
            'jenis_kelamin'       => 'L',
            'alamt'               => 'Jl. Pendidikan No. 12, Metro',
            'no_telepon'          => '081234567890',
        ]);

        // 4. Master Data Awal
        $publisher = Publisher::firstOrCreate(['nama_penerbit' => 'Informatika Bandung']);
        $author    = Author::firstOrCreate(['nama_penulis' => 'Budi Raharjo']);
        $category  = Category::firstOrCreate(['nama_kategori' => 'Pemrograman & Web']);
        $rak       = RakBuku::firstOrCreate(['kode_rak' => 'RAK-A1'], [
            'nama_rak'         => 'Rak Teknologi Informasi',
            'deskripsi_lokasi' => 'Lantai 1 Sayap Kanan',
        ]);

        $book = Book::firstOrCreate(['isbn' => '9786237131501'], [
            'judul'          => 'Pemrograman Web Modern dengan Laravel',
            'tahun_terbit'   => 2025,
            'sinopsis'       => 'Panduan komprehensif membangun aplikasi web skala produksi dengan Laravel dan MySQL.',
            'publisher_id'   => $publisher->id,
            'edisi'          => 'Revisi 2',
            'jumlah_halaman' => 420,
            'bahasa'         => 'Indonesia',
            'stok_tersedia'  => 2,
            'total_stok'     => 2,
        ]);

        $book->authors()->syncWithoutDetaching([$author->id]);
        $book->categories()->syncWithoutDetaching([$category->id]);

        EksemplarBuku::firstOrCreate(['kode_barcode' => 'BC-00001'], [
            'buku_id' => $book->id,
            'rak_id'  => $rak->id,
            'kondisi' => 'bagus',
            'status'  => 'tersedia',
        ]);

        EksemplarBuku::firstOrCreate(['kode_barcode' => 'BC-00002'], [
            'buku_id' => $book->id,
            'rak_id'  => $rak->id,
            'kondisi' => 'bagus',
            'status'  => 'tersedia',
        ]);
    }
}