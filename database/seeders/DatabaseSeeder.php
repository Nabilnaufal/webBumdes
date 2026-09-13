<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Product;
use App\Models\setting;
use App\Models\Umkm;
use App\Models\BumdesProduct;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        setting::updateOrCreate(
            ['id' => 1],
            [
                'nama_desa' => 'Bumdes Desa Marindal',
                'email' => 'halo@desamarindal2.id',
                'alamat' => 'Jl. Raya Marindal 2 No. 1, Medan',
                'deskripsi' => 'Portal resmi Bumdes Desa Marindal dan UMKM lokal.',
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@desamarindal2.id'],
            [
                'name' => 'Super Admin',
                'role' => 'superadmin',
                'password' => 'password',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@desamarindal2.id'],
            [
                'name' => 'Admin Desa',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        BumdesProduct::firstOrCreate(
            ['nama' => 'Paket Sembako Bumdes'],
            ['kategori' => 'Kebutuhan Pokok', 'harga' => 150000, 'satuan' => 'paket', 'status' => 'Tampil', 'urutan' => 1, 'deskripsi' => 'Paket kebutuhan pokok pilihan dari Bumdes.', 'tampil_beranda' => true]
        );

        $kopi = Umkm::firstOrCreate(
            ['nama' => 'Kopi Lereng Marindal'],
            [
                'kategori' => 'Kuliner',
                'pemilik' => 'Andi Pratama',
                'kontak' => '08123456789',
                'alamat' => 'RT 02 / RW 01 Dusun Krajan',
                'deskripsi' => 'Produsen olahan biji kopi pilihan lereng pegunungan desa dengan cita rasa khas nusantara.',
                'status' => 'Aktif',
                'tampil_beranda' => true,
            ]
        );

        Product::firstOrCreate(
            ['umkm_id' => $kopi->id, 'nama' => 'Kopi Arabika Gayo (250g)'],
            [
                'kategori' => 'Minuman',
                'harga' => 85000,
                'satuan' => '250 gram',
                'status' => 'Tampil',
                'urutan' => 1,
                'deskripsi' => 'Biji kopi arabika pilihan dengan aroma floral yang harum dan aftertaste cokelat yang lembut.',
                'tampil_beranda' => true,
            ]
        );

        Product::firstOrCreate(
            ['umkm_id' => $kopi->id, 'nama' => 'Kopi Robusta House Blend (500g)'],
            [
                'kategori' => 'Minuman',
                'harga' => 65000,
                'satuan' => '500 gram',
                'status' => 'Tampil',
                'urutan' => 2,
                'deskripsi' => 'Racikan kopi robusta khas lereng gunung dengan rasa kuat (bold) dan crema melimpah.',
                'tampil_beranda' => false,
            ]
        );

        $anyaman = Umkm::firstOrCreate(
            ['nama' => 'Anyaman Rasa'],
            [
                'kategori' => 'Kerajinan',
                'pemilik' => 'Siti Aminah',
                'kontak' => '08234567890',
                'alamat' => 'RT 05 / RW 02 Dusun Tegal',
                'deskripsi' => 'Kerajinan tangan bambu dan serat alam khas desa yang ramah lingkungan dan bernilai seni.',
                'status' => 'Aktif',
                'tampil_beranda' => true,
            ]
        );

        Product::firstOrCreate(
            ['umkm_id' => $anyaman->id, 'nama' => 'Tas Anyaman Bambu Motif Batik'],
            [
                'kategori' => 'Kerajinan Tangan',
                'harga' => 120000,
                'satuan' => 'pcs',
                'status' => 'Tampil',
                'urutan' => 1,
                'deskripsi' => 'Tas anyaman bambu handmade yang kuat, stylish, dan estetik untuk souvenir maupun pemakaian sehari-hari.',
                'tampil_beranda' => true,
            ]
        );

        Agenda::firstOrCreate(
            ['judul' => 'Rapat Koordinasi Pengurus BUMDes Kuartal III'],
            [
                'tanggal_mulai' => '2026-08-24',
                'tanggal_selesai' => '2026-08-24',
                'jam_mulai' => '09.00 WIB',
                'jam_selesai' => '12.00 WIB',
                'lokasi' => 'Balai Bumdes Desa Marindal',
                'kategori' => 'Rapat',
                'penyelenggara' => 'BUMDes Marindal 2',
                'peserta' => 'Pengurus BUMDes',
                'deskripsi' => 'Evaluasi pencapaian program, penyusunan RAB, dan pembahasan pengembangan unit pertokoan desa.',
                'status' => 'Akan Datang',
                'tampil_publik' => true,
            ]
        );

        Agenda::firstOrCreate(
            ['judul' => 'Pelatihan Digital Marketing untuk Pelaku UMKM'],
            [
                'tanggal_mulai' => '2026-08-18',
                'tanggal_selesai' => '2026-08-20',
                'jam_mulai' => '08.00 WIB',
                'jam_selesai' => '15.00 WIB',
                'lokasi' => 'Gedung BUMDes Lt. 2',
                'kategori' => 'Pelatihan',
                'penyelenggara' => 'BUMDes Marindal 2',
                'peserta' => '30 Pelaku UMKM',
                'deskripsi' => 'Workshop intensif pemasaran digital, foto produk, dan pengelolaan toko online bagi mitra UMKM BUMDes.',
                'status' => 'Berlangsung',
                'tampil_publik' => true,
            ]
        );
    }
}
