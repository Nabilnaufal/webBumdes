<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Product;
use App\Models\setting;
use App\Models\Umkm;
use App\Models\UnitDesa;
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
                'nama_desa' => 'Desa Marindal 2',
                'email' => 'halo@desamarindal2.id',
                'alamat' => 'Jl. Raya Marindal 2 No. 1, Medan',
                'deskripsi' => 'Portal resmi Unit Desa & UMKM Desa Marindal 2 — ruang kolaborasi warga, potensi lokal, dan ekonomi desa.',
            ]
        );

        User::firstOrCreate(
            ['email' => 'superadmin@desamarindal2.id'],
            [
                'name' => 'Super Admin',
                'role' => 'superadmin',
                'password' => bcrypt('password'),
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

        UnitDesa::upsert([
            ['nama' => 'BUMDes Desa Marindal 2', 'penanggung_jawab' => 'Rizal Hidayat', 'kategori' => 'Ekonomi', 'deskripsi' => 'Mengelola unit usaha pertokoan desa, lapangan kerja, dan kemitraan ekonomi warga.', 'urutan' => 1, 'status' => 'Aktif'],
            ['nama' => 'PKK Desa Marindal 2', 'penanggung_jawab' => 'Sari Wulandari', 'kategori' => 'Sosial & Keluarga', 'deskripsi' => 'Program pemberdayaan keluarga, kesehatan balita, dan pelatihan kriya ibu-ibu.', 'urutan' => 2, 'status' => 'Aktif'],
            ['nama' => 'Karang Taruna', 'penanggung_jawab' => 'Fajar Nugraha', 'kategori' => 'Kepemudaan', 'deskripsi' => 'Wadah pemuda berkreasi, turnamen olahraga, dan aksi tanggap bencana desa.', 'urutan' => 3, 'status' => 'Aktif'],
            ['nama' => 'Posyandu Desa', 'penanggung_jawab' => 'Dr. Anita', 'kategori' => 'Kesehatan', 'deskripsi' => 'Layanan pemeriksaan gizi rutin, imunisasi balita, dan penyuluhan lansia.', 'urutan' => 4, 'status' => 'Aktif'],
            ['nama' => 'Gapoktan Desa Marindal 2', 'penanggung_jawab' => 'Pak Sutrisno', 'kategori' => 'Pertanian', 'deskripsi' => 'Gabungan kelompok tani untuk penyaluran pupuk, irigasi, dan modernisasi tani.', 'urutan' => 5, 'status' => 'Aktif'],
            ['nama' => 'Koperasi Warga', 'penanggung_jawab' => 'Hj. Zubaidah', 'kategori' => 'Keuangan Warga', 'deskripsi' => 'Layanan simpan pinjam modal usaha dan distribusi sembako murah warga desa.', 'urutan' => 6, 'status' => 'Aktif'],
        ], ['nama'], ['penanggung_jawab', 'kategori', 'deskripsi', 'urutan', 'status', 'updated_at']);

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
                'lokasi' => 'Balai Desa Marindal 2',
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
