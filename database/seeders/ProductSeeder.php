<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Jasa Printing
        $services = [
            [
                'name' => 'Print Hitam Putih A4',
                'type' => 'jasa',
                'price' => 500,
                'description' => 'Print dokumen hitam putih ukuran A4 dengan kualitas standar',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Print Warna A4',
                'type' => 'jasa',
                'price' => 2000,
                'description' => 'Print dokumen berwarna ukuran A4 dengan kualitas tinggi',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Print Hitam Putih A3',
                'type' => 'jasa',
                'price' => 1000,
                'description' => 'Print dokumen hitam putih ukuran A3',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jilid Soft Cover',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Jilid dokumen dengan soft cover yang rapi',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Laminating A4',
                'type' => 'jasa',
                'price' => 3000,
                'description' => 'Laminating dokumen A4 untuk perlindungan extra',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Fotocopy A4',
                'type' => 'jasa',
                'price' => 300,
                'description' => 'Fotocopy dokumen ukuran A4',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Fotocopy Warna',
                'type' => 'jasa',
                'price' => 1000,
                'description' => 'Layanan penggandaan dokumen berwarna',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Scan Dokumen (A4/F4)',
                'type' => 'jasa',
                'price' => 2000,
                'description' => 'Scan dokumen fisik ke format PDF/JPG',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jilid Spiral Kawat',
                'type' => 'jasa',
                'price' => 15000,
                'description' => 'Jilid menggunakan ring kawat (bisa buka 360 derajat)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jilid Hard Cover (Skripsi)',
                'type' => 'jasa',
                'price' => 35000,
                'description' => 'Jilid sampul tebal dengan tulisan emas (Poli)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Pas Foto',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Cetak foto ukuran 2x3, 3x4, atau 4x6 (per paket)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jasa Pengetikan',
                'type' => 'jasa',
                'price' => 3000,
                'description' => 'Jasa ketik dokumen dari tulis tangan ke Word',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Potong Kertas (Cutting)',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Potong merapikan pinggiran kertas dengan mesin',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Kirim Email / Pindah Data',
                'type' => 'jasa',
                'price' => 3000,
                'description' => 'Jasa kirim file scan via email atau copy ke USB',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Press ID Card',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Cetak kartu member/ID bahan PVC kaku',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jilid Mika Transparan',
                'type' => 'jasa',
                'price' => 3000,
                'description' => 'Jilid biasa tanpa lakban (staples + mika)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Sticker A3+ (Bontax/Vinyl)',
                'type' => 'jasa',
                'price' => 15000,
                'description' => 'Cetak sticker dalam lembaran A3+ (potong sendiri)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Kartu Nama (1 Box)',
                'type' => 'jasa',
                'price' => 45000,
                'description' => 'Cetak kartu nama isi 100 lembar + box',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Burning CD/DVD Data',
                'type' => 'jasa',
                'price' => 10000,
                'description' => 'Jasa memindahkan data ke keping CD/DVD (termasuk kepingan)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jasa Desain / Edit Ringan',
                'type' => 'jasa',
                'price' => 10000,
                'description' => 'Biaya jasa edit foto, layout brosur, atau desain simpel',
                'stock' => 0,
                'is_active' => true
            ],
             [
                'name' => 'Cetak Banner/Spanduk (Per Meter)',
                'type' => 'jasa',
                'price' => 25000,
                'description' => 'Cetak spanduk outdoor bahan flexi per meter persegi',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Pembuatan Stempel Flash (Warna)',
                'type' => 'jasa',
                'price' => 65000,
                'description' => 'Pembuatan stempel otomatis tanpa bantalan tinta',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jilid Spiral Plastik',
                'type' => 'jasa',
                'price' => 10000,
                'description' => 'Jilid menggunakan ring plastik (biasa untuk makalah)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak X-Banner + Tiang',
                'type' => 'jasa',
                'price' => 85000,
                'description' => 'Paket cetak banner berdiri ukuran 60x160cm lengkap dengan rangka',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Foto Polaroid (2R)',
                'type' => 'jasa',
                'price' => 2000,
                'description' => 'Cetak foto ala polaroid ukuran 2R per lembar',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Brosur A5 (Flyer)',
                'type' => 'jasa',
                'price' => 1500,
                'description' => 'Cetak brosur promosi ukuran setengah A4 (Art Paper)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Scan OCR (Editable Text)',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Scan dokumen fisik diubah menjadi teks yang bisa diedit (Word)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Laminasi Dingin (Sticker/Foto)',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Lapisan pelindung plastik tanpa pemanas (tekstur doff/glossy)',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Jasa Install Ulang / Software',
                'type' => 'jasa',
                'price' => 50000,
                'description' => 'Jasa install ulang Windows atau aplikasi Office ringan',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Top Up Pulsa / E-Wallet',
                'type' => 'jasa',
                'price' => 2000,
                'description' => 'Biaya admin untuk isi saldo Dana, OVO, Gopay, atau Token Listrik',
                'stock' => 0,
                'is_active' => true
            ],
            [
                'name' => 'Cetak Sertifikat (Kertas Linen/TIK)',
                'type' => 'jasa',
                'price' => 5000,
                'description' => 'Print sertifikat menggunakan kertas bertekstur tebal',
                'stock' => 0,
                'is_active' => true
            ]
        ];

        // Produk Stationery
        $products = [
            [
                'name' => 'Pulpen Standard',
                'type' => 'barang',
                'price' => 2500,
                'description' => 'Pulpen tinta biru dengan kualitas standar',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Buku Tulis A5',
                'type' => 'barang',
                'price' => 5000,
                'description' => 'Buku tulis ukuran A5 38 lembar',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Stabilo',
                'type' => 'barang',
                'price' => 7000,
                'description' => 'Highlighter untuk menandai teks penting',
                'stock' => 30,
                'is_active' => true
            ],
            [
                'name' => 'Pensil 2B',
                'type' => 'barang',
                'price' => 2000,
                'description' => 'Pensil 2B untuk menulis dan menggambar',
                'stock' => 80,
                'is_active' => true
            ],
            [
                'name' => 'Penghapus',
                'type' => 'barang',
                'price' => 1500,
                'description' => 'Penghapus karet berkualitas tinggi',
                'stock' => 60,
                'is_active' => true
            ],
            [
                'name' => 'Map Plastik',
                'type' => 'barang',
                'price' => 1000,
                'description' => 'Map plastik untuk menyimpan dokumen',
                'stock' => 40,
                'is_active' => true
            ],
            [
                'name' => 'Kertas HVS A4 75gsm (Per Rim)',
                'type' => 'barang',
                'price' => 65000,
                'description' => 'Kertas putih A4 satu rim (500 lembar)',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Kertas F4 70gsm (Per Rim)',
                'type' => 'barang',
                'price' => 70000,
                'description' => 'Kertas Folio F4 satu rim (500 lembar)',
                'stock' => 30,
                'is_active' => true
            ],
            [
                'name' => 'Map Kertas (Stopmap)',
                'type' => 'barang',
                'price' => 2000,
                'description' => 'Map penyimpan dokumen bahan kertas kambing',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Amplop Coklat Tali',
                'type' => 'barang',
                'price' => 2500,
                'description' => 'Amplop lamaran kerja ukuran folio dengan tali',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Amplop Putih Kabinet',
                'type' => 'barang',
                'price' => 25000,
                'description' => 'Amplop surat resmi putih (harga per kotak)',
                'stock' => 10,
                'is_active' => true
            ],
            [
                'name' => 'Correction Tape (Tipe-X Kertas)',
                'type' => 'barang',
                'price' => 8000,
                'description' => 'Penghapus pulpen model pita kertas',
                'stock' => 24,
                'is_active' => true
            ],
            [
                'name' => 'Isi Staples No. 10',
                'type' => 'barang',
                'price' => 2500,
                'description' => 'Refill staples ukuran kecil standar',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Lem Glue Stick',
                'type' => 'barang',
                'price' => 7000,
                'description' => 'Lem kertas padat, tidak mengotori tangan',
                'stock' => 20,
                'is_active' => true
            ],
            [
                'name' => 'Penggaris Plastik 30cm',
                'type' => 'barang',
                'price' => 3000,
                'description' => 'Penggaris sekolah bahan plastik',
                'stock' => 30,
                'is_active' => true
            ],
            [
                'name' => 'Cutter Kecil',
                'type' => 'barang',
                'price' => 5000,
                'description' => 'Pisau pemotong kertas portable',
                'stock' => 20,
                'is_active' => true
            ],
            [
                'name' => 'Materai 10.000',
                'type' => 'barang',
                'price' => 12000,
                'description' => 'Materai tempel untuk dokumen penting',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Flashdisk 32GB (Sandisk/Sejenis)',
                'type' => 'barang',
                'price' => 65000,
                'description' => 'Media penyimpanan data USB drive',
                'stock' => 5,
                'is_active' => true
            ],
            [
                'name' => 'Spidol Boardmarker (Hitam/Biru)',
                'type' => 'barang',
                'price' => 8000,
                'description' => 'Spidol untuk papan tulis putih (bisa dihapus)',
                'stock' => 24,
                'is_active' => true
            ],
            [
                'name' => 'Binder Clip (Penjepit Kertas)',
                'type' => 'barang',
                'price' => 3000,
                'description' => 'Klip penjepit besi hitam berbagai ukuran (per kotak kecil)',
                'stock' => 30,
                'is_active' => true
            ],
            [
                'name' => 'Lakban Hitam Besar (Cloth Tape)',
                'type' => 'barang',
                'price' => 12000,
                'description' => 'Lakban kain hitam kuat untuk jilid atau packing',
                'stock' => 15,
                'is_active' => true
            ],
              [
                'name' => 'Kertas Buffalo / Cover (Per Lembar)',
                'type' => 'barang',
                'price' => 1000,
                'description' => 'Kertas tebal bertekstur warna-warni untuk jilid',
                'stock' => 200,
                'is_active' => true
            ],
            [
                'name' => 'Double Tape (Isolasi Bolak-balik)',
                'type' => 'barang',
                'price' => 4000,
                'description' => 'Perekat dua sisi ukuran sedang',
                'stock' => 30,
                'is_active' => true
            ],
            [
                'name' => 'Gunting Ukuran Sedang',
                'type' => 'barang',
                'price' => 8000,
                'description' => 'Gunting kertas stainless steel tajam',
                'stock' => 15,
                'is_active' => true
            ],
            [
                'name' => 'Buku Gambar A3',
                'type' => 'barang',
                'price' => 6000,
                'description' => 'Buku gambar ukuran besar untuk tugas sekolah',
                'stock' => 25,
                'is_active' => true
            ],
            [
                'name' => 'Tali ID Card + Holder',
                'type' => 'barang',
                'price' => 5000,
                'description' => 'Paket tali lanyard dan tempat kartu nama plastik',
                'stock' => 50,
                'is_active' => true
            ],
            [
                'name' => 'Baterai AA / AAA (Per Pasang)',
                'type' => 'barang',
                'price' => 5000,
                'description' => 'Baterai jam dinding atau remote (Merk ABC/Sejenis)',
                'stock' => 40,
                'is_active' => true
            ],
            [
                'name' => 'Kalkulator 12 Digit',
                'type' => 'barang',
                'price' => 45000,
                'description' => 'Kalkulator dagang ukuran sedang',
                'stock' => 10,
                'is_active' => true
            ],
            [
                'name' => 'Odner / Box File Besar',
                'type' => 'barang',
                'price' => 25000,
                'description' => 'Map hard cover tebal penyimpanan arsip kantor',
                'stock' => 12,
                'is_active' => true
            ],
            [
                'name' => 'Kabel Data (Micro/Type-C)',
                'type' => 'barang',
                'price' => 15000,
                'description' => 'Kabel charger dan transfer data HP',
                'stock' => 20,
                'is_active' => true
            ],
            [
                'name' => 'Spidol Kecil Warna-Warni',
                'type' => 'barang',
                'price' => 2000,
                'description' => 'Spidol kecil untuk mewarnai atau menandai',
                'stock' => 100,
                'is_active' => true
            ],
            [
                'name' => 'Sticky Notes (Post-It)',
                'type' => 'barang',
                'price' => 6000,
                'description' => 'Kertas catatan kecil dengan perekat',
                'stock' => 20,
                'is_active' => true
            ]
        ];
        

        foreach ($services as $service) {
            Product::create($service);
        }

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}