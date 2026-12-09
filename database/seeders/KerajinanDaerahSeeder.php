<?php

namespace Database\Seeders;

use App\Models\KerajinanDaerah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KerajinanDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kecamatan'         => 'Tahunan',
                'kerajinan_utama'   => 'Kursi Ukir Jati',
                'tagline'           => 'Pusat Ukiran Kayu Jepara',
                'deskripsi_singkat' => 'Tahunan dikenal sebagai sentra utama industri ukiran kayu Jepara. Ratusan pengrajin menghasilkan kursi, meja, dan lemari ukir berkualitas tinggi dari kayu jati pilihan.',
                'deskripsi_lengkap' => "Kecamatan Tahunan merupakan jantung industri mebel dan ukiran Jepara. Sejak berabad-abad lalu, kawasan ini telah menghasilkan pengrajin kayu yang terampil dengan teknik ukiran tangan yang diwariskan turun-temurun.\n\nSetiap lembar kayu dipahat dengan teliti menggunakan pahat khusus. Motif ukiran khas Jepara meliputi motif daun, bunga, dan geometris yang kaya makna budaya.\n\nProduk unggulan dari Tahunan meliputi kursi tamu ukir, lemari pakaian ukir, meja makan, dan berbagai ornamen interior.",
                'warna'             => '#8A5A3B',
                'bahan_utama'       => 'Kayu Jati',
                'sejak'             => 'Abad ke-15',
                'produk_unggulan'   => 'Kursi Ukir, Lemari Jati, Meja Makan',
            ],
            [
                'kecamatan'         => 'Pecangaan',
                'kerajinan_utama'   => 'Furniture Ekspor',
                'tagline'           => 'Sentra Mebel Ekspor Berkualitas',
                'deskripsi_singkat' => 'Pecangaan merupakan kawasan industri mebel ekspor terbesar di Jepara. Produknya dikirim ke Eropa, Amerika, dan Asia dengan desain kontemporer.',
                'deskripsi_lengkap' => "Kecamatan Pecangaan telah berkembang menjadi kawasan industri mebel berorientasi ekspor. Puluhan showroom dan workshop mebel berjejer di sepanjang jalan utama.\n\nFurniture yang diproduksi menggabungkan desain modern dengan teknik tradisional Jepara. Kayu jati dan mahoni menjadi bahan utama yang diproses dengan standar internasional.\n\nPasar ekspor utama meliputi negara-negara Eropa Barat, Amerika Serikat, dan Australia.",
                'warna'             => '#6B8F4A',
                'bahan_utama'       => 'Kayu Jati & Mahoni',
                'sejak'             => '1980-an',
                'produk_unggulan'   => 'Sofa Set, Dining Set, Bedroom Set',
            ],
            [
                'kecamatan'         => 'Jepara',
                'kerajinan_utama'   => 'Ukiran Relief & Patung',
                'tagline'           => 'Kota Ukir Indonesia',
                'deskripsi_singkat' => 'Kota Jepara adalah pusat budaya ukiran dengan sejarah panjang sejak era Kerajaan Mataram. Ukiran relief kayu dan patung dekoratif menjadi ikon daerah ini.',
                'deskripsi_lengkap' => "Jepara dikenal di seluruh Indonesia dan mancanegara sebagai Kota Ukir. Tradisi ukiran ini diperkirakan berkembang sejak masa Ratu Kalinyamat pada abad ke-16.\n\nUkiran relief Jepara memiliki ciri khas motif naturalis—daun, bunga, burung—yang berbeda dengan daerah ukiran lain di Indonesia. Tingkat detail dan kehalusan ukiran menjadi standar tersendiri.\n\nMuseum RA Kartini dan Kawasan Wisata Ukiran di Kota Jepara menjadi referensi bagi wisatawan dan pembeli.",
                'warna'             => '#C17A3A',
                'bahan_utama'       => 'Kayu Jati',
                'sejak'             => 'Abad ke-16',
                'produk_unggulan'   => 'Panel Ukiran, Patung Dekoratif, Pigura',
            ],
            [
                'kecamatan'         => 'Kalinyamatan',
                'kerajinan_utama'   => 'Tenun Troso',
                'tagline'           => 'Warisan Tenun Jawa Pesisir',
                'deskripsi_singkat' => 'Desa Troso di Kalinyamatan menghasilkan kain tenun tradisional dengan corak khas Jawa pesisiran. Proses pembuatannya masih menggunakan alat tenun bukan mesin (ATBM).',
                'deskripsi_lengkap' => "Kain Tenun Troso adalah produk tekstil tradisional yang telah mendapat pengakuan sebagai warisan budaya. Dibuat di Desa Troso, Kecamatan Kalinyamatan, kain ini diproduksi menggunakan Alat Tenun Bukan Mesin (ATBM).\n\nMotif kain Troso kaya akan warna dan corak, terinspirasi dari alam dan budaya Jawa pesisiran. Proses pembuatan satu lembar kain membutuhkan waktu 1-3 hari tergantung kerumitan motif.\n\nKain Troso digunakan untuk pakaian adat, seragam, dan aksesori fashion bernilai tinggi.",
                'warna'             => '#5B6B9A',
                'bahan_utama'       => 'Benang Sutra & Katun',
                'sejak'             => 'Abad ke-17',
                'produk_unggulan'   => 'Kain Tenun, Sarung, Selendang',
            ],
            [
                'kecamatan'         => 'Mlonggo',
                'kerajinan_utama'   => 'Kerajinan Rotan & Anyaman',
                'tagline'           => 'Anyaman Tradisional Pesisir',
                'deskripsi_singkat' => 'Mlonggo dikenal dengan kerajinan rotan dan anyaman bambu yang dipadukan dengan desain modern. Produknya banyak digunakan sebagai furnitur outdoor dan dekorasi rumah.',
                'deskripsi_lengkap' => "Kecamatan Mlonggo mengembangkan kerajinan rotan dan anyaman bambu yang menggabungkan teknik tradisional dengan desain kontemporer.\n\nPengrajin di Mlonggo terampil membuat berbagai produk dari kursi rotan, keranjang, hingga lampu dekoratif. Produk-produk ini semakin diminati pasar ekspor karena nilai estetika dan ramah lingkungannya.\n\nPelatihan kerajinan rotan secara rutin dilakukan oleh pemerintah daerah untuk melestarikan dan mengembangkan industri ini.",
                'warna'             => '#7A9B6A',
                'bahan_utama'       => 'Rotan & Bambu',
                'sejak'             => '1950-an',
                'produk_unggulan'   => 'Kursi Rotan, Keranjang, Lampu Hias',
            ],
            [
                'kecamatan'         => 'Karimunjawa',
                'kerajinan_utama'   => 'Kerajinan Laut & Souvenir',
                'tagline'           => 'Surga Kerajinan Bahari',
                'deskripsi_singkat' => 'Karimunjawa menghasilkan kerajinan berbahan baku laut seperti kerang, karang fosil, dan kayu apung. Souvenir khas pulau ini menjadi oleh-oleh populer wisatawan.',
                'deskripsi_lengkap' => "Kepulauan Karimunjawa menghasilkan kerajinan unik berbahan alam laut yang tidak ditemukan di daerah lain. Pengrajin lokal memanfaatkan kerang laut, karang mati, dan kayu apung menjadi produk bernilai seni tinggi.\n\nKerajinan Karimunjawa mencerminkan kekayaan alam bahari. Tiap produk dibuat dengan tangan dan tidak ada yang identik satu sama lain.\n\nSelain kerajinan, Karimunjawa juga mengembangkan batik bermotif laut yang kini mulai dikenal secara nasional.",
                'warna'             => '#3A7A9B',
                'bahan_utama'       => 'Kerang, Karang Fosil, Kayu Apung',
                'sejak'             => 'Turun-temurun',
                'produk_unggulan'   => 'Hiasan Kerang, Gelang, Batik Motif Laut',
            ],
        ];

        foreach ($data as $item) {
            KerajinanDaerah::updateOrCreate(
                ['kecamatan' => $item['kecamatan']],
                array_merge($item, [
                    'slug'  => Str::slug($item['kecamatan']),
                    'aktif' => true,
                ])
            );
        }
    }
}
