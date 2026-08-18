<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // KATEGORI
        // =========================

        $categories = [
            [
                'slug' => 'material-bangunan',
                'name' => 'Material Bangunan',
                'description' => 'Berbagai kebutuhan material bangunan berkualitas',
                'icon' => 'fas fa-bricks',
                'is_active' => true,
            ],
            [
                'slug' => 'atap-penutup',
                'name' => 'Atap & Penutup',
                'description' => 'Solusi atap dan penutup bangunan',
                'icon' => 'fas fa-home',
                'is_active' => true,
            ],
            [
                'slug' => 'cat',
                'name' => 'Cat & Pengecatan',
                'description' => 'Produk cat dan pengecatan berkualitas',
                'icon' => 'fas fa-paint-brush',
                'is_active' => true,
            ],
            [
                'slug' => 'keramik',
                'name' => 'Keramik & Lantai',
                'description' => 'Keramik dan material lantai',
                'icon' => 'fas fa-th-large',
                'is_active' => true,
            ],
            [
                'slug' => 'sanitary',
                'name' => 'Sanitary & Perlengkapan',
                'description' => 'Perlengkapan kamar mandi dan sanitary',
                'icon' => 'fas fa-toilet',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // Ambil kategori
        $materialCategory = Category::where('slug', 'material-bangunan')->first();
        $atapCategory = Category::where('slug', 'atap-penutup')->first();
        $catCategory = Category::where('slug', 'cat')->first();
        $keramikCategory = Category::where('slug', 'keramik')->first();
        $sanitaryCategory = Category::where('slug', 'sanitary')->first();

        // =========================
        // PRODUK
        // =========================

        $products = [

            // ==========================================
            // 1. ALDERON - GARANSI 20 TAHUN
            // ==========================================
            [
                'category_id' => $atapCategory->id,
                'name' => 'Alderon',
                'slug' => 'alderon',
                'description' => 'Alderon adalah produk atap berkualitas premium yang cocok untuk berbagai kebutuhan bangunan. Tahan terhadap cuaca ekstrem, sinar UV, dan korosi. Material ini dirancang untuk memberikan perlindungan maksimal dengan tampilan yang elegan dan modern.',
                'specification' => json_encode([
                    'Bahan' => 'Polimer Komposit Premium',
                    'Ketahanan' => 'Anti UV, Anti Korosi, Anti Bocor',
                    'Garansi' => '20 Tahun',  // ← DIUBAH MENJADI 20 TAHUN
                    'Warna' => 'Putih Dof, Abu-abu, Biru, Translucent',
                    'Ketebalan' => '10 mm (Double Layer) / 1.2 mm (Single Layer)',
                    'Lebar Efektif' => '86 cm (Double Layer) / 76 cm (Single Layer)',
                    'Panjang' => '4m, 5m, 6m',
                    'Type' => 'Double Layer (4 warna), Single Layer (3 type), Aksesoris',
                ]),
                'image' => 'images/products/alderon.jpg',
                'images' => json_encode([
                    'images/products/alderon.jpg',
                ]),
                'price' => 350000,
                'stock' => 'Tersedia',
                'is_featured' => true,
                'is_active' => true,
            ],

            // ==========================================
            // 2. RUCIKA KILEN GREEN
            // ==========================================
            [
                'category_id' => $materialCategory->id,
                'name' => 'Rucika ',
                'slug' => 'rucika',
                'description' => 'Rucika adalah pipa dan fitting PVC berkualitas tinggi dengan teknologi ramah lingkungan. Dirancang untuk sistem perpipaan yang tahan lama, aman, dan efisien. Produk ini memiliki ketahanan korosi yang sangat baik dan sistem sambungan yang mudah serta rapat.',
                'specification' => json_encode([
                    'Bahan' => 'PVC Green',
                    'Standar' => 'SNI 06-0084-2002',
                    'Ketahanan' => 'Tahan Korosi, Tahan Kimia', 
                    'Sistem' => 'Sambungan Lem',
                    'Garansi' => '5 Tahun',
                    'Keunggulan' => 'Ramah Lingkungan, Bebas Timbal',
                    'Ukuran' => '1/2 inch - 4 inch',
                ]),
                'image' => 'images/products/rucika-kilen-green.jpg',
                'images' => json_encode([
                    'images/products/rucika-kilen-green.jpg',
                ]),
                'price' => 275000,
                'stock' => 'Tersedia',
                'is_featured' => true,
                'is_active' => true,
            ],

            // ==========================================
            // 3. SOLARTUFF
            // ==========================================
            [
                'category_id' => $atapCategory->id,
                'name' => 'SolarTuff',
                'slug' => 'solartuff',
                'description' => 'SolarTuff adalah atap polikarbonat premium yang menawarkan kombinasi sempurna antara kekuatan, keindahan, dan perlindungan. Material ini transparan namun sangat kuat, memberikan pencahayaan alami optimal sambil melindungi dari sinar UV berbahaya. Cocok untuk kanopi, teras, dan area yang membutuhkan pencahayaan alami.',
                'specification' => json_encode([
                    'Bahan' => 'Polikarbonat Premium',
                    'Perlindungan' => 'UV Protection 99.9%',
                    'Ketebalan' => '4mm, 6mm, 8mm, 10mm',
                    'Garansi' => '10 Tahun',
                    'Warna' => 'Transparan, Opal, Bronze, Hijau',
                    'Lebar' => '210 cm',
                    'Panjang' => '3m, 4m, 5m, 6m',
                ]),
                'image' => 'images/products/solartuff.jpg',
                'images' => json_encode([
                    'images/products/solartuff.jpg',
                ]),
                'price' => 425000,
                'stock' => 'Tersedia',
                'is_featured' => true,
                'is_active' => true,
            ],

            // ==========================================
            // 4. KERAMIK LANTAI PREMIUM
            // ==========================================
            [
                'category_id' => $keramikCategory->id,
                'name' => 'Keramik Lantai Premium',
                'slug' => 'keramik-lantai-premium',
                'description' => 'Keramik lantai berkualitas premium dengan desain modern dan elegan. Tahan lama, mudah dibersihkan, dan tersedia dalam berbagai motif pilihan. Cocok untuk rumah tinggal, perkantoran, dan ruang komersial. Material porselen dengan ketahanan gores dan licin yang sangat baik.',
                'specification' => json_encode([
                    'Ukuran' => '40x40 cm, 60x60 cm',
                    'Material' => 'Porselen Premium',
                    'Ketahanan' => 'Anti Gores, Anti Licin, Anti Noda',
                    'Motif' => 'Marmer, Kayu, Polos, Motif Geometris',
                    'Warna' => 'Putih, Abu-abu, Krem, Coklat, Hitam',
                    'Kegunaan' => 'Lantai Rumah, Kantor, Ruang Komersial',
                ]),
                'image' => 'images/products/keramik-lantai-premium.jpg',
                'images' => json_encode([
                    'images/products/keramik-lantai-premium.jpg',
                ]),
                'price' => 185000,
                'stock' => 'Tersedia',
                'is_featured' => false,
                'is_active' => true,
            ],

            // ==========================================
            // 5. CAT INTERIOR PREMIUM
            // ==========================================
            [
                'category_id' => $catCategory->id,
                'name' => 'Cat Interior Premium',
                'slug' => 'cat-interior-premium',
                'description' => 'Cat interior berkualitas premium untuk memberikan hasil akhir yang elegan dan tahan lama. Formula khusus anti jamur dan anti noda membuat dinding tetap bersih dan indah. Tersedia dalam berbagai pilihan warna yang dapat disesuaikan dengan tema ruangan Anda.',
                'specification' => json_encode([
                    'Volume' => '5kg, 25kg',
                    'Jenis' => 'Water-based (Ramah Lingkungan)',
                    'Ketahanan' => 'Anti Jamur, Anti Noda, Anti Retak',
                    'Daya Sebar' => '8-10 m²/kg',
                    'Warna' => 'Putih, Krem, Abu-abu, Biru Muda, Hijau Muda, Pink Muda',
                    'Finishing' => 'Dof (Matte), Gloss (Mengkilap), Satin (Semi Gloss)',
                ]),
                'image' => 'images/products/cat-interior-premium.jpg',
                'images' => json_encode([
                    'images/products/cat-interior-premium.jpg',
                ]),
                'price' => 220000,
                'stock' => 'Tersedia',
                'is_featured' => false,
                'is_active' => true,
            ],

            // ==========================================
            // 6. WASTAFEL MINIMALIS
            // ==========================================
            [
                'category_id' => $sanitaryCategory->id,
                'name' => 'Wastafel Minimalis',
                'slug' => 'wastafel-minimalis',
                'description' => 'Wastafel dengan desain minimalis dan modern, cocok untuk kamar mandi atau area cuci. Material keramik premium yang tahan lama dan mudah dibersihkan. Tersedia dalam berbagai pilihan ukuran dan model yang elegan.',
                'specification' => json_encode([
                    'Material' => 'Keramik Premium',
                    'Ukuran' => '60x45 cm, 50x40 cm, 70x50 cm',
                    'Warna' => 'Putih, Hitam, Abu-abu',
                    'Model' => 'Drop-in, Under-mount, Wall-hung',
                    'Garansi' => '2 Tahun',
                    'Perlengkapan' => 'Kran (Opsional), Saluran Pembuangan',
                ]),
                'image' => 'images/products/wastafel-minimalis.jpg',
                'images' => json_encode([
                    'images/products/wastafel-minimalis.jpg',
                ]),
                'price' => 450000,
                'stock' => 'Tersedia',
                'is_featured' => false,
                'is_active' => true,
            ],

            // ==========================================
            // 7. KERAMIK DINDING MODERN
            // ==========================================
            [
                'category_id' => $keramikCategory->id,
                'name' => 'Keramik Dinding Modern',
                'slug' => 'keramik-dinding-modern',
                'description' => 'Keramik dinding dengan tampilan modern dan elegan, cocok untuk berbagai ruangan seperti kamar mandi, dapur, dan ruang tamu. Memberikan kesan mewah dan bersih pada interior rumah Anda. Material porselen berkualitas tinggi dengan berbagai motif pilihan.',
                'specification' => json_encode([
                    'Ukuran' => '30x60 cm, 20x40 cm',
                    'Material' => 'Porselen Premium',
                    'Motif' => 'Marmer, Kayu, Polos, Motif Geometris, Batu Alam',
                    'Warna' => 'Putih, Abu-abu, Krem, Coklat, Hitam',
                    'Kegunaan' => 'Dinding Kamar Mandi, Dapur, Ruang Tamu',
                    'Ketahanan' => 'Anti Air, Anti Noda, Mudah Dibersihkan',
                ]),
                'image' => 'images/products/keramik-dinding-modern.jpg',
                'images' => json_encode([
                    'images/products/keramik-dinding-modern.jpg',
                ]),
                'price' => 165000,
                'stock' => 'Tersedia',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        // Simpan produk
        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }

        // Informasi hasil seeder
        $this->command->info('✅ Produk berhasil di-seed!');
        $this->command->info('📦 Total produk: ' . Product::count());
        $this->command->info('📂 Total kategori: ' . Category::count());
        $this->command->info(
            '⭐ Produk unggulan: ' .
            Product::where('is_featured', true)->count()
        );
    }
}