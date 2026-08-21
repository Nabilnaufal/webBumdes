<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UnitDesa;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        UnitDesa::upsert([
            ['nama' => 'BUMDes Desa Sukamaju', 'penanggung_jawab' => 'Rizal Hidayat', 'kategori' => 'Ekonomi', 'deskripsi' => 'Mengelola unit usaha pertokoan desa, lapangan kerja, dan kemitraan ekonomi warga.', 'urutan' => 1, 'status' => 'Aktif'],
            ['nama' => 'PKK Desa Sukamaju', 'penanggung_jawab' => 'Sari Wulandari', 'kategori' => 'Sosial & Keluarga', 'deskripsi' => 'Program pemberdayaan keluarga, kesehatan balita, dan pelatihan kriya ibu-ibu.', 'urutan' => 2, 'status' => 'Aktif'],
            ['nama' => 'Karang Taruna', 'penanggung_jawab' => 'Fajar Nugraha', 'kategori' => 'Kepemudaan', 'deskripsi' => 'Wadah pemuda berkreasi, turnamen olahraga, dan aksi tanggap bencana desa.', 'urutan' => 3, 'status' => 'Aktif'],
            ['nama' => 'Posyandu Desa', 'penanggung_jawab' => 'Dr. Anita', 'kategori' => 'Kesehatan', 'deskripsi' => 'Layanan pemeriksaan gizi rutin, imunisasi balita, dan penyuluhan lansia.', 'urutan' => 4, 'status' => 'Aktif'],
            ['nama' => 'Gapoktan Desa Sukamaju', 'penanggung_jawab' => 'Pak Sutrisno', 'kategori' => 'Pertanian', 'deskripsi' => 'Gabungan kelompok tani untuk penyaluran pupuk, irigasi, dan modernisasi tani.', 'urutan' => 5, 'status' => 'Aktif'],
            ['nama' => 'Koperasi Warga', 'penanggung_jawab' => 'Hj. Zubaidah', 'kategori' => 'Keuangan Warga', 'deskripsi' => 'Layanan simpan pinjam modal usaha dan distribusi sembako murah warga desa.', 'urutan' => 6, 'status' => 'Aktif'],
        ], ['nama'], ['penanggung_jawab', 'kategori', 'deskripsi', 'urutan', 'status', 'updated_at']);
    }
}
