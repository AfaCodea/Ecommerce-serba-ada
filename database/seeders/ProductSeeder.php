<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Elektronik
            [
                'name' => 'Smartphone Samsung Galaxy S24',
                'slug' => 'smartphone-samsung-galaxy-s24',
                'description' => 'Smartphone flagship Samsung dengan kamera 200MP dan performa tinggi. Dilengkapi dengan layar AMOLED 6.2 inci, baterai 4000mAh, dan chipset Snapdragon 8 Gen 3. Mendukung 5G dan memiliki sistem operasi Android 14.',
                'short_description' => 'Smartphone flagship Samsung dengan kamera 200MP dan performa tinggi',
                'price' => 15000000,
                'stock_quantity' => 50,
                'sku' => 'SAMSUNG-S24-001',
                'category_id' => 1,
                'weight' => 0.2,
                'dimensions' => '15.5x7.2x0.8 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop ASUS ROG Strix G15',
                'slug' => 'laptop-asus-rog-strix-g15',
                'description' => 'Gaming laptop dengan processor AMD Ryzen 7 6800H dan GPU RTX 4060. Dilengkapi dengan RAM 16GB DDR5, SSD 512GB NVMe, dan layar 15.6 inci 144Hz. Cocok untuk gaming dan productivity.',
                'short_description' => 'Gaming laptop dengan RTX 4060 dan Ryzen 7',
                'price' => 18000000,
                'stock_quantity' => 25,
                'sku' => 'ASUS-ROG-G15-001',
                'category_id' => 1,
                'weight' => 2.3,
                'dimensions' => '35.4x25.9x2.1 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Headphone Sony WH-1000XM5',
                'slug' => 'headphone-sony-wh-1000xm5',
                'description' => 'Wireless noise-cancelling headphone dengan kualitas audio premium. Baterai tahan hingga 30 jam, charging cepat 3 menit untuk 3 jam pemakaian, dan kontrol touch yang responsif.',
                'short_description' => 'Wireless noise-cancelling headphone premium',
                'price' => 5500000,
                'stock_quantity' => 30,
                'sku' => 'SONY-WH1000XM5-001',
                'category_id' => 1,
                'weight' => 0.25,
                'dimensions' => '20x18x8 cm',
                'is_active' => true,
            ],

            // Fashion
            [
                'name' => 'Kaos Polo Uniqlo Premium',
                'slug' => 'kaos-polo-uniqlo-premium',
                'description' => 'Kaos polo berkualitas tinggi dari Uniqlo dengan bahan katun premium yang nyaman dipakai. Desain klasik dengan kualitas jahitan yang tahan lama.',
                'short_description' => 'Kaos polo katun premium dari Uniqlo',
                'price' => 299000,
                'stock_quantity' => 100,
                'sku' => 'UNIQLO-POLO-001',
                'category_id' => 2,
                'weight' => 0.2,
                'dimensions' => '70x50x1 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Sepatu Nike Air Max 270',
                'slug' => 'sepatu-nike-air-max-270',
                'description' => 'Sepatu sneakers Nike dengan teknologi Air Max untuk kenyamanan maksimal. Upper mesh breathable dan sole yang responsif untuk aktivitas sehari-hari.',
                'short_description' => 'Sneakers Nike Air Max 270 dengan teknologi terbaru',
                'price' => 2500000,
                'stock_quantity' => 75,
                'sku' => 'NIKE-AM270-001',
                'category_id' => 2,
                'weight' => 0.8,
                'dimensions' => '32x22x12 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Jaket Hoodie Champion',
                'slug' => 'jaket-hoodie-champion',
                'description' => 'Jaket hoodie Champion dengan bahan fleece yang hangat dan nyaman. Desain casual dengan hood yang dapat disesuaikan.',
                'short_description' => 'Jaket hoodie Champion dengan bahan fleece hangat',
                'price' => 850000,
                'stock_quantity' => 60,
                'sku' => 'CHAMPION-HOODIE-001',
                'category_id' => 2,
                'weight' => 0.6,
                'dimensions' => '60x50x3 cm',
                'is_active' => true,
            ],

            // Rumah Tangga
            [
                'name' => 'Blender Philips HR2115',
                'slug' => 'blender-philips-hr2115',
                'description' => 'Blender Philips dengan motor 350W dan 5 pisau stainless steel untuk hasil yang halus. Kapasitas 1.5 liter dengan desain ergonomis.',
                'short_description' => 'Blender Philips 350W dengan 5 pisau stainless steel',
                'price' => 850000,
                'stock_quantity' => 30,
                'sku' => 'PHILIPS-BL-001',
                'category_id' => 3,
                'weight' => 1.2,
                'dimensions' => '20x15x35 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Vacuum Cleaner Electrolux',
                'slug' => 'vacuum-cleaner-electrolux',
                'description' => 'Vacuum cleaner Electrolux dengan daya hisap kuat dan filter HEPA untuk udara bersih. Dilengkapi dengan berbagai attachment untuk pembersihan menyeluruh.',
                'short_description' => 'Vacuum cleaner Electrolux dengan filter HEPA',
                'price' => 1200000,
                'stock_quantity' => 20,
                'sku' => 'ELECTROLUX-VC-001',
                'category_id' => 3,
                'weight' => 3.5,
                'dimensions' => '30x25x120 cm',
                'is_active' => true,
            ],

            // Olahraga
            [
                'name' => 'Dumbbell Set 20kg',
                'slug' => 'dumbbell-set-20kg',
                'description' => 'Set dumbbell 20kg dengan grip ergonomis untuk latihan fitness di rumah. Bahan besi berkualitas tinggi dengan lapisan anti karat.',
                'short_description' => 'Dumbbell set 20kg dengan grip ergonomis',
                'price' => 1200000,
                'stock_quantity' => 20,
                'sku' => 'DUMBBELL-20KG-001',
                'category_id' => 4,
                'weight' => 20,
                'dimensions' => '35x15x15 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Yoga Mat Premium',
                'slug' => 'yoga-mat-premium',
                'description' => 'Yoga mat premium dengan bahan TPE yang aman dan anti slip. Ketebalan 6mm untuk kenyamanan maksimal saat berlatih yoga.',
                'short_description' => 'Yoga mat premium TPE anti slip 6mm',
                'price' => 450000,
                'stock_quantity' => 40,
                'sku' => 'YOGA-MAT-001',
                'category_id' => 4,
                'weight' => 1.2,
                'dimensions' => '180x60x0.6 cm',
                'is_active' => true,
            ],
        ];

        $productImages = [
            // Elektronik
            'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=300&fit=crop', // Smartphone
            'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop', // Laptop
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop', // Headphone
            
            // Fashion
            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=300&fit=crop', // Kaos
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=300&fit=crop', // Sepatu
            'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=300&fit=crop', // Jaket
            
            // Rumah Tangga
            'https://images.unsplash.com/photo-1585515655854-8d5d4b8a8b8b?w=400&h=300&fit=crop', // Blender
            'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop', // Vacuum
            
            // Olahraga
            'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop', // Dumbbell
            'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&h=300&fit=crop', // Yoga Mat
        ];

        foreach ($products as $index => $productData) {
            $product = Product::create($productData);
            
            // Add sample product image from Unsplash
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $productImages[$index] ?? 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=300&fit=crop',
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }
    }
}
