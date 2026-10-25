<?php

namespace Database\Seeders;

use App\Models\BumdesProduct;
use Illuminate\Database\Seeder;

class BumdesProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['nama' => 'Paket Sembako Bumdes', 'kategori' => 'Kebutuhan Pokok', 'harga' => 150000, 'satuan' => 'paket', 'foto' => 'seeders/bumdes-sembako.svg', 'deskripsi' => 'Beras, minyak, gula, dan kebutuhan pokok pilihan dalam satu paket hemat.'],
            ['nama' => 'Air Minum Isi Ulang Desa', 'kategori' => 'Layanan Desa', 'harga' => 8000, 'satuan' => 'galon', 'foto' => 'seeders/bumdes-air.svg', 'deskripsi' => 'Air minum isi ulang yang diproses dan dikelola oleh unit usaha BUMDes.'],
            ['nama' => 'Pupuk Kompos Organik', 'kategori' => 'Pertanian', 'harga' => 25000, 'satuan' => '5 kg', 'foto' => 'seeders/bumdes-pupuk.svg', 'deskripsi' => 'Pupuk kompos dari pengolahan limbah organik untuk kebun warga.'],
            ['nama' => 'Beras Desa Premium', 'kategori' => 'Pertanian', 'harga' => 72000, 'satuan' => '5 kg', 'foto' => 'seeders/bumdes-beras.svg', 'deskripsi' => 'Beras premium hasil panen petani lokal yang dipasarkan melalui BUMDes.'],
            ['nama' => 'Paket Oleh-oleh Marindal', 'kategori' => 'Produk Lokal', 'harga' => 125000, 'satuan' => 'paket', 'foto' => 'seeders/bumdes-oleh.svg', 'deskripsi' => 'Kurasi camilan, kopi, dan kerajinan terbaik dari UMKM desa.'],
        ];

        foreach ($products as $position => $product) {
            BumdesProduct::updateOrCreate(
                ['nama' => $product['nama']],
                array_merge($product, [
                    'status' => 'Tampil',
                    'urutan' => $position + 1,
                    'tampil_beranda' => true,
                ])
            );
        }
    }
}
