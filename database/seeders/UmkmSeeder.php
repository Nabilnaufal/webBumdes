<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        $umkms = [
            [
                'nama' => 'Kopi Lereng Marindal', 'kategori' => 'Kuliner', 'pemilik' => 'Andi Pratama',
                'kontak' => '08123456789', 'alamat' => 'Dusun Krajan RT 02 / RW 01',
                'foto' => 'seeders/umkm-kopi.svg', 'tampil_beranda' => true,
                'deskripsi' => 'Kopi arabika dan robusta pilihan yang disangrai segar oleh petani lokal Marindal.',
                'products' => [
                    ['nama' => 'Kopi Arabika Gayo (250g)', 'kategori' => 'Minuman', 'harga' => 85000, 'satuan' => '250 gram', 'foto' => 'seeders/umkm-kopi.svg', 'deskripsi' => 'Aroma floral dengan aftertaste cokelat yang lembut.'],
                    ['nama' => 'Kopi Robusta House Blend (500g)', 'kategori' => 'Minuman', 'harga' => 65000, 'satuan' => '500 gram', 'foto' => 'seeders/umkm-kopi.svg', 'deskripsi' => 'Racikan kopi robusta dengan rasa bold dan crema melimpah.'],
                ],
            ],
            [
                'nama' => 'Anyaman Rasa', 'kategori' => 'Kerajinan', 'pemilik' => 'Siti Aminah',
                'kontak' => '08234567890', 'alamat' => 'Dusun Tegal RT 05 / RW 02',
                'foto' => 'seeders/umkm-anyaman.svg', 'tampil_beranda' => true,
                'deskripsi' => 'Kerajinan bambu dan serat alam handmade yang ramah lingkungan serta bernilai seni.',
                'products' => [
                    ['nama' => 'Tas Anyaman Bambu Motif Batik', 'kategori' => 'Kerajinan Tangan', 'harga' => 120000, 'satuan' => 'pcs', 'foto' => 'seeders/umkm-anyaman.svg', 'deskripsi' => 'Tas kuat dan estetik untuk oleh-oleh maupun pemakaian sehari-hari.'],
                    ['nama' => 'Keranjang Serbaguna Pandan', 'kategori' => 'Kerajinan Tangan', 'harga' => 75000, 'satuan' => 'pcs', 'foto' => 'seeders/umkm-anyaman.svg', 'deskripsi' => 'Keranjang anyaman ringan untuk penyimpanan di rumah.'],
                ],
            ],
            [
                'nama' => 'Dapur Rasa Marindal', 'kategori' => 'Kuliner', 'pemilik' => 'Rina Lestari',
                'kontak' => '081376543210', 'alamat' => 'Jalan Melati No. 14',
                'foto' => 'seeders/umkm-kuliner.svg', 'tampil_beranda' => true,
                'deskripsi' => 'Olahan pangan rumahan dengan bahan segar dan cita rasa khas Sumatera Utara.',
                'products' => [
                    ['nama' => 'Sambal Andaliman', 'kategori' => 'Makanan', 'harga' => 35000, 'satuan' => '150 gram', 'foto' => 'seeders/umkm-kuliner.svg', 'deskripsi' => 'Sambal pedas segar dengan aroma andaliman khas tanah Batak.'],
                    ['nama' => 'Rendang Jamur Tiram', 'kategori' => 'Makanan', 'harga' => 45000, 'satuan' => '250 gram', 'foto' => 'seeders/umkm-kuliner.svg', 'deskripsi' => 'Rendang nabati gurih yang cocok untuk stok lauk keluarga.'],
                ],
            ],
            [
                'nama' => 'Batik Serumpun', 'kategori' => 'Fashion', 'pemilik' => 'Dewi Sari',
                'kontak' => '082168901234', 'alamat' => 'Dusun Suka Maju RT 03 / RW 01',
                'foto' => 'seeders/umkm-batik.svg', 'tampil_beranda' => true,
                'deskripsi' => 'Kain dan aksesori batik dengan motif terinspirasi dari alam serta budaya desa.',
                'products' => [
                    ['nama' => 'Kain Batik Cap Marindal', 'kategori' => 'Fashion', 'harga' => 185000, 'satuan' => '2 meter', 'foto' => 'seeders/umkm-batik.svg', 'deskripsi' => 'Kain batik cap bernuansa alam untuk busana dan dekorasi.'],
                    ['nama' => 'Scarf Batik Motif Pucuk', 'kategori' => 'Fashion', 'harga' => 95000, 'satuan' => 'pcs', 'foto' => 'seeders/umkm-batik.svg', 'deskripsi' => 'Scarf lembut dengan motif pucuk yang mudah dipadukan.'],
                ],
            ],
            [
                'nama' => 'Tani Hijau Organik', 'kategori' => 'Pertanian', 'pemilik' => 'Budi Santoso',
                'kontak' => '081265432198', 'alamat' => 'Lahan Tani Dusun Harapan',
                'foto' => 'seeders/umkm-tani.svg', 'tampil_beranda' => true,
                'deskripsi' => 'Menyediakan sayuran hidroponik dan hasil tani organik yang dipanen segar.',
                'products' => [
                    ['nama' => 'Beras Merah Organik', 'kategori' => 'Pertanian', 'harga' => 28000, 'satuan' => '1 kg', 'foto' => 'seeders/umkm-tani.svg', 'deskripsi' => 'Beras merah organik kaya serat, diproses tanpa pemutih.'],
                    ['nama' => 'Sayur Hidroponik Mix', 'kategori' => 'Pertanian', 'harga' => 18000, 'satuan' => 'paket', 'foto' => 'seeders/umkm-tani.svg', 'deskripsi' => 'Paket selada, pakcoy, dan kale yang dipanen berdasarkan pesanan.'],
                ],
            ],
            [
                'nama' => 'Keripik Makmur', 'kategori' => 'Kuliner', 'pemilik' => 'Nurhayati',
                'kontak' => '081370001122', 'alamat' => 'Jalan Karya Bakti No. 8',
                'foto' => 'seeders/umkm-keripik.svg', 'tampil_beranda' => false,
                'deskripsi' => 'Camilan renyah berbahan singkong dan pisang dari kebun warga desa.',
                'products' => [
                    ['nama' => 'Keripik Singkong Balado', 'kategori' => 'Makanan', 'harga' => 22000, 'satuan' => '200 gram', 'foto' => 'seeders/umkm-keripik.svg', 'deskripsi' => 'Keripik singkong tipis dengan bumbu balado gurih pedas.'],
                    ['nama' => 'Keripik Pisang Cokelat', 'kategori' => 'Makanan', 'harga' => 25000, 'satuan' => '200 gram', 'foto' => 'seeders/umkm-keripik.svg', 'deskripsi' => 'Irisan pisang renyah dengan taburan cokelat.'],
                ],
            ],
            [
                'nama' => 'Madu Hutan Sejahtera', 'kategori' => 'Pertanian', 'pemilik' => 'Fajar Hidayat',
                'kontak' => '082276543219', 'alamat' => 'Dusun Bukit Sari RT 01 / RW 03',
                'foto' => 'seeders/umkm-madu.svg', 'tampil_beranda' => false,
                'deskripsi' => 'Madu murni dari peternak lebah lokal dengan proses panen yang menjaga kualitas.',
                'products' => [
                    ['nama' => 'Madu Hutan Murni', 'kategori' => 'Pertanian', 'harga' => 90000, 'satuan' => '250 ml', 'foto' => 'seeders/umkm-madu.svg', 'deskripsi' => 'Madu hutan murni tanpa campuran, dikemas higienis.'],
                    ['nama' => 'Propolis Madu', 'kategori' => 'Kesehatan', 'harga' => 55000, 'satuan' => '30 ml', 'foto' => 'seeders/umkm-madu.svg', 'deskripsi' => 'Ekstrak propolis praktis untuk melengkapi kebutuhan keluarga.'],
                ],
            ],
            [
                'nama' => 'Segar Juice', 'kategori' => 'Minuman', 'pemilik' => 'Lilis Wulandari',
                'kontak' => '081290876543', 'alamat' => 'Pasar Desa Blok B No. 3',
                'foto' => 'seeders/umkm-minuman.svg', 'tampil_beranda' => false,
                'deskripsi' => 'Minuman buah asli tanpa pewarna dengan bahan baku dari kebun sekitar desa.',
                'products' => [
                    ['nama' => 'Jus Markisa Asli', 'kategori' => 'Minuman', 'harga' => 15000, 'satuan' => 'botol 300 ml', 'foto' => 'seeders/umkm-minuman.svg', 'deskripsi' => 'Jus markisa segar dengan rasa asam manis yang menyegarkan.'],
                    ['nama' => 'Sirup Markisa', 'kategori' => 'Minuman', 'harga' => 38000, 'satuan' => '500 ml', 'foto' => 'seeders/umkm-minuman.svg', 'deskripsi' => 'Konsentrat markisa untuk sajian keluarga di rumah.'],
                ],
            ],
            [
                'nama' => 'Ikan Asap Berkah', 'kategori' => 'Perikanan', 'pemilik' => 'Yusuf Hamzah',
                'kontak' => '082112345678', 'alamat' => 'Dusun Nelayan RT 04 / RW 02',
                'foto' => 'seeders/umkm-ikan.svg', 'tampil_beranda' => false,
                'deskripsi' => 'Mengolah hasil perairan menjadi ikan asap dan sambal siap santap.',
                'products' => [
                    ['nama' => 'Ikan Lele Asap', 'kategori' => 'Makanan', 'harga' => 45000, 'satuan' => '500 gram', 'foto' => 'seeders/umkm-ikan.svg', 'deskripsi' => 'Lele asap gurih dengan aroma kayu yang khas.'],
                    ['nama' => 'Sambal Ikan Asap', 'kategori' => 'Makanan', 'harga' => 30000, 'satuan' => '250 gram', 'foto' => 'seeders/umkm-ikan.svg', 'deskripsi' => 'Sambal ikan asap pedas gurih, cocok untuk nasi hangat.'],
                ],
            ],
            [
                'nama' => 'Kue Bunda', 'kategori' => 'Kuliner', 'pemilik' => 'Maya Siregar',
                'kontak' => '081365498721', 'alamat' => 'Jalan Merdeka No. 22',
                'foto' => 'seeders/umkm-kue.svg', 'tampil_beranda' => false,
                'deskripsi' => 'Kue rumahan untuk teman minum kopi, hantaran, dan acara keluarga.',
                'products' => [
                    ['nama' => 'Bolu Pisang Kukus', 'kategori' => 'Makanan', 'harga' => 40000, 'satuan' => 'loyang', 'foto' => 'seeders/umkm-kue.svg', 'deskripsi' => 'Bolu lembut dengan pisang matang dari kebun warga.'],
                    ['nama' => 'Brownies Ubi Ungu', 'kategori' => 'Makanan', 'harga' => 55000, 'satuan' => 'loyang', 'foto' => 'seeders/umkm-kue.svg', 'deskripsi' => 'Brownies legit dengan warna alami dari ubi ungu.'],
                ],
            ],
        ];

        foreach ($umkms as $umkmData) {
            $products = $umkmData['products'];
            unset($umkmData['products']);

            $umkm = Umkm::updateOrCreate(['nama' => $umkmData['nama']], array_merge($umkmData, ['status' => 'Aktif']));

            foreach ($products as $position => $productData) {
                Product::updateOrCreate(
                    ['umkm_id' => $umkm->id, 'nama' => $productData['nama']],
                    array_merge($productData, [
                        'status' => 'Tampil',
                        'urutan' => $position + 1,
                        'tampil_beranda' => $position === 0,
                    ])
                );
            }
        }
    }
}
