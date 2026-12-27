<?php

namespace Database\Seeders\Demo;

use App\Models\Products;
use Illuminate\Database\Seeder;

/**
 * Katalog produk contoh (Robusta) untuk halaman publik & admin.
 * Idempoten berdasarkan SKU.
 */
class DemoCatalogProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'robusta-lampung-green-bean-grade-1',
                'sku' => 'RB-LPG-G1-1KG',
                'name' => 'Robusta Lampung Green Bean Grade 1',
                'category' => 'Green Bean',
                'origin' => 'Lampung Barat',
                'price' => 92000,
                'quantity' => 120,
                'unit' => 'kg',
                'weight_grams' => 1000,
                'cover' => 'images/landing/quality-green-beans.jpg',
                'description' => 'Biji kopi Robusta Lampung pilihan dengan proses natural dan kadar air terkontrol.',
                'details' => "Robusta Lampung Grade 1 berasal dari kebun rakyat di pegunungan Lampung Barat.\n\nKarakter: body tebal, keasaman rendah, aroma cokelat dan rempah.\nCocok untuk espresso blend maupun dark roast. Dikemas dalam karung food grade 1 kg.",
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'robusta-gayo-green-bean-premium',
                'sku' => 'RB-GAYO-PRM-1KG',
                'name' => 'Robusta Gayo Green Bean Premium',
                'category' => 'Green Bean',
                'origin' => 'Aceh Tengah',
                'price' => 108000,
                'quantity' => 85,
                'unit' => 'kg',
                'weight_grams' => 1000,
                'cover' => 'images/landing/hero-slide-harvest.jpg',
                'description' => 'Robusta dataran tinggi Gayo dengan profil rasa nutty dan body penuh.',
                'details' => "Dipanen dari kebun dataran tinggi Gayo, Aceh Tengah.\n\nProses: natural. Kadar air terjaga di bawah 12,5%.\nKarakter: nutty, dark chocolate, sedikit rempah dengan aftertaste panjang.",
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'robusta-lokal-medium-roast-500g',
                'sku' => 'RB-ROAST-MED-500',
                'name' => 'Robusta Lokal Medium Roast 500 g',
                'category' => 'Roasted',
                'origin' => 'Sumatera Selatan',
                'price' => 85000,
                'quantity' => 60,
                'unit' => 'pack',
                'weight_grams' => 500,
                'cover' => 'images/landing/hero-slide-cherries.jpg',
                'description' => 'Biji Robusta yang disangrai medium, seimbang antara body dan aroma.',
                'details' => "Disangrai dalam batch kecil untuk menjaga kesegaran.\n\nProfil sangrai: medium.\nKarakter: cokelat, kacang panggang, sedikit caramel.\nKemasan zipper 500 g dengan one-way valve.",
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'robusta-bengkulu-green-bean',
                'sku' => 'RB-BKL-GB-1KG',
                'name' => 'Robusta Bengkulu Green Bean',
                'category' => 'Green Bean',
                'origin' => 'Bengkulu',
                'price' => 88000,
                'quantity' => 95,
                'unit' => 'kg',
                'weight_grams' => 1000,
                'cover' => 'images/landing/hero-slide-warehouse.jpg',
                'description' => 'Green bean Robusta Bengkulu dengan karakter earthy dan body tebal.',
                'details' => "Ditambahkan dari kebun rakyat di pesisir Bengkulu.\n\nProses: semi-wash.\nKarakter: earthy, rempah, dark cocoa.\nIdeal untuk blend espresso atau kopi susu.",
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'robusta-jambi-natural-green-bean',
                'sku' => 'RB-JMB-NAT-1KG',
                'name' => 'Robusta Jambi Natural Green Bean',
                'category' => 'Green Bean',
                'origin' => 'Kerinci, Jambi',
                'price' => 96000,
                'quantity' => 70,
                'unit' => 'kg',
                'weight_grams' => 1000,
                'cover' => 'images/landing/hero-slide-inspect.jpg',
                'description' => 'Robusta dataran tinggi Jambi dengan fermentasi natural terkendali.',
                'details' => "Berasal dari kawasan Kerinci, Jambi.\n\nProses: natural 14 hari dengan pengeringan bertahap.\nKarakter: fruity, cokelat gelap, sedikit herbal.",
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'robusta-lampung-dark-roast-1kg',
                'sku' => 'RB-ROAST-DRK-1KG',
                'name' => 'Robusta Lampung Dark Roast 1 kg',
                'category' => 'Roasted',
                'origin' => 'Lampung Barat',
                'price' => 165000,
                'quantity' => 45,
                'unit' => 'kg',
                'weight_grams' => 1000,
                'cover' => 'images/landing/traceability-coffee-cherries.jpg',
                'description' => 'Sangrai dark untuk espresso dengan body pekat dan pahit terkendali.',
                'details' => "Sangrai dark roast untuk kebutuhan barista dan kedai kopi.\n\nProfil: smoky, dark chocolate, molasses.\nKemasan 1 kg food grade dengan one-way valve.",
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'robusta-bubuk-200g',
                'sku' => 'RB-BUBUK-200',
                'name' => 'Kopi Robusta Bubuk 200 g',
                'category' => 'Roasted',
                'origin' => 'Sumatera Selatan',
                'price' => 45000,
                'quantity' => 75,
                'unit' => 'pack',
                'weight_grams' => 200,
                'cover' => 'images/landing/origin-coffee-farmer.jpg',
                'description' => 'Kopi Robusta bubuk halus, praktis untuk seduh tubruk dan moka pot.',
                'details' => "Digiling halus setelah sangrai medium-dark.\n\nCocok untuk seduh tubruk, moka pot, dan Vietnamese drip.\nKemasan zipper 200 g.",
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'slug' => 'paket-sampel-cupping-robusta',
                'sku' => 'RB-SAMPLE-3X100',
                'name' => 'Paket Sampel Cupping Robusta',
                'category' => 'Sample',
                'origin' => 'Sumatera',
                'price' => 120000,
                'quantity' => 25,
                'unit' => 'paket',
                'weight_grams' => 300,
                'cover' => 'images/landing/hero-coffee-plantation.jpg',
                'description' => 'Tiga sampel green bean Robusta dari origin berbeda untuk uji cupping.',
                'details' => "Berisi 3 kantong @100 g: Lampung, Gayo, dan Bengkulu.\n\nDisertai kartu catatan cupping untuk membantu tim quality control membandingkan profil.",
                'is_featured' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($products as $product) {
            Products::updateOrCreate(
                ['sku' => $product['sku']],
                array_merge($product, [
                    'is_active' => true,
                ])
            );
        }
    }
}
