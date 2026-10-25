<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $berita = [
            [
                'judul' => 'Penjualan Beras Premium Bumdes Meningkat',
                'foto' => 'seeders/berita-kegiatan.svg',
                'deskripsi' => 'Produk beras premium Bumdes terjual sebanyak 1.000 kemasan melalui toko dan pemesanan warga.',
            ],
            [
                'judul' => 'Kopi Lokal Marindal 2 Diminati Warga',
                'foto' => 'seeders/berita-pelatihan.svg',
                'deskripsi' => 'Kopi lokal dari pelaku UMKM mitra Bumdes mencatat peningkatan pemesanan selama pekan ini.',
            ],
            [
                'judul' => 'Katalog Produk Bumdes Desa Telah Diperbarui',
                'foto' => 'seeders/berita-bazaar.svg',
                'deskripsi' => 'Beberapa produk kebutuhan pokok, pertanian, dan oleh-oleh UMKM telah ditambahkan ke katalog Bumdes.',
            ],
            [
                'judul' => 'Sayur Hidroponik Tani Hijau Terjual Habis',
                'foto' => 'seeders/berita-panen.svg',
                'deskripsi' => 'Stok sayur hidroponik dari mitra Tani Hijau terjual habis setelah dipasarkan melalui katalog Bumdes.',
            ],
            [
                'judul' => 'Produk Lokal Desa Makin Dikenal',
                'foto' => 'seeders/berita-bazaar.svg',
                'deskripsi' => 'Produk lokal warga semakin dikenal melalui katalog digital dan promosi Bumdes kepada masyarakat.',
            ],
        ];

        foreach ($berita as $item) {
            Agenda::updateOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
