<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $agendas = [
            [
                'judul' => 'Rapat Koordinasi Pengurus BUMDes Kuartal III',
                'tanggal_mulai' => '2026-10-28', 'tanggal_selesai' => '2026-10-28',
                'jam_mulai' => '09.00 WIB', 'jam_selesai' => '12.00 WIB',
                'lokasi' => 'Balai Bumdes Marindal 2', 'kategori' => 'Rapat',
                'penyelenggara' => 'BUMDes Marindal 2', 'peserta' => 'Pengurus BUMDes dan perangkat desa',
                'foto' => 'seeders/berita-kegiatan.svg', 'status' => 'Akan Datang',
                'deskripsi' => 'Evaluasi pencapaian program, penyusunan RAB, dan pembahasan pengembangan unit usaha desa.',
            ],
            [
                'judul' => 'Pelatihan Digital Marketing untuk Pelaku UMKM',
                'tanggal_mulai' => '2026-10-20', 'tanggal_selesai' => '2026-10-21',
                'jam_mulai' => '08.00 WIB', 'jam_selesai' => '15.00 WIB',
                'lokasi' => 'Gedung BUMDes Lantai 2', 'kategori' => 'Pelatihan',
                'penyelenggara' => 'BUMDes Marindal 2', 'peserta' => '30 pelaku UMKM desa',
                'foto' => 'seeders/berita-pelatihan.svg', 'status' => 'Selesai',
                'deskripsi' => 'Pelatihan pemasaran digital, foto produk, dan pengelolaan katalog online bagi mitra UMKM BUMDes.',
            ],
            [
                'judul' => 'BUMDes Resmi Membuka Katalog Produk Desa',
                'tanggal_mulai' => '2026-10-15', 'tanggal_selesai' => '2026-10-15',
                'jam_mulai' => '10.00 WIB', 'jam_selesai' => '12.00 WIB',
                'lokasi' => 'Kantor BUMDes Marindal 2', 'kategori' => 'Pameran / Bazaar',
                'penyelenggara' => 'BUMDes Marindal 2', 'peserta' => 'Warga dan pelaku UMKM desa',
                'foto' => 'seeders/berita-bazaar.svg', 'status' => 'Selesai',
                'deskripsi' => 'Katalog digital BUMDes menghadirkan produk kebutuhan pokok, pertanian, dan oleh-oleh dari warga desa.',
            ],
            [
                'judul' => 'Panen Perdana Sayur Hidroponik Tani Hijau',
                'tanggal_mulai' => '2026-10-10', 'tanggal_selesai' => '2026-10-10',
                'jam_mulai' => '07.00 WIB', 'jam_selesai' => '10.00 WIB',
                'lokasi' => 'Kebun Hidroponik Dusun Harapan', 'kategori' => 'Panen',
                'penyelenggara' => 'Tani Hijau Organik bersama BUMDes', 'peserta' => 'Kelompok tani dan warga desa',
                'foto' => 'seeders/berita-panen.svg', 'status' => 'Selesai',
                'deskripsi' => 'Panen perdana sayuran hidroponik hasil pendampingan BUMDes dan kelompok tani untuk memenuhi kebutuhan warga.',
            ],
            [
                'judul' => 'Bazaar Produk Lokal Desa Marindal 2',
                'tanggal_mulai' => '2026-11-07', 'tanggal_selesai' => '2026-11-08',
                'jam_mulai' => '08.00 WIB', 'jam_selesai' => '16.00 WIB',
                'lokasi' => 'Lapangan Desa Marindal 2', 'kategori' => 'Pameran / Bazaar',
                'penyelenggara' => 'BUMDes Marindal 2', 'peserta' => 'UMKM, kelompok tani, dan warga umum',
                'foto' => 'seeders/berita-bazaar.svg', 'status' => 'Akan Datang',
                'deskripsi' => 'Bazaar akhir pekan untuk memperkenalkan produk unggulan warga dan memperluas pasar UMKM desa.',
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::updateOrCreate(['judul' => $agenda['judul']], array_merge($agenda, ['tampil_publik' => true]));
        }
    }
}
