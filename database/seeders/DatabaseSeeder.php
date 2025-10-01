<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Serba Ada',
            'email' => 'admin@serbaada.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta',
        ]);

        // Create sample user
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567891',
            'address' => 'Jl. User No. 1, Jakarta',
        ]);

        // Create categories
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik berkualitas tinggi',
                'is_active' => true,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian dan aksesoris fashion terbaru',
                'is_active' => true,
            ],
            [
                'name' => 'Rumah Tangga',
                'slug' => 'rumah-tangga',
                'description' => 'Kebutuhan rumah tangga lengkap',
                'is_active' => true,
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Perlengkapan olahraga dan fitness',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create sample products
        $products = [
            [
                'name' => 'Smartphone Samsung Galaxy S24',
                'slug' => 'smartphone-samsung-galaxy-s24',
                'description' => 'Smartphone flagship Samsung dengan kamera 200MP dan performa tinggi. Dilengkapi dengan layar AMOLED 6.2 inci dan baterai 4000mAh.',
                'short_description' => 'Smartphone flagship Samsung dengan kamera 200MP',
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
                'description' => 'Gaming laptop dengan processor AMD Ryzen 7 dan GPU RTX 4060. Cocok untuk gaming dan productivity.',
                'short_description' => 'Gaming laptop dengan RTX 4060',
                'price' => 18000000,
                'stock_quantity' => 25,
                'sku' => 'ASUS-ROG-G15-001',
                'category_id' => 1,
                'weight' => 2.3,
                'dimensions' => '35.4x25.9x2.1 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Kaos Polo Uniqlo Premium',
                'slug' => 'kaos-polo-uniqlo-premium',
                'description' => 'Kaos polo berkualitas tinggi dari Uniqlo dengan bahan katun premium yang nyaman dipakai.',
                'short_description' => 'Kaos polo katun premium',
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
                'description' => 'Sepatu sneakers Nike dengan teknologi Air Max untuk kenyamanan maksimal.',
                'short_description' => 'Sneakers Nike Air Max 270',
                'price' => 2500000,
                'stock_quantity' => 75,
                'sku' => 'NIKE-AM270-001',
                'category_id' => 2,
                'weight' => 0.8,
                'dimensions' => '32x22x12 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Blender Philips HR2115',
                'slug' => 'blender-philips-hr2115',
                'description' => 'Blender Philips dengan motor 350W dan 5 pisau stainless steel untuk hasil yang halus.',
                'short_description' => 'Blender Philips 350W',
                'price' => 850000,
                'stock_quantity' => 30,
                'sku' => 'PHILIPS-BL-001',
                'category_id' => 3,
                'weight' => 1.2,
                'dimensions' => '20x15x35 cm',
                'is_active' => true,
            ],
            [
                'name' => 'Dumbbell Set 20kg',
                'slug' => 'dumbbell-set-20kg',
                'description' => 'Set dumbbell 20kg dengan grip ergonomis untuk latihan fitness di rumah.',
                'short_description' => 'Dumbbell set 20kg',
                'price' => 1200000,
                'stock_quantity' => 20,
                'sku' => 'DUMBBELL-20KG-001',
                'category_id' => 4,
                'weight' => 20,
                'dimensions' => '35x15x15 cm',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Add sample product image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => '/images/sample-product.jpg',
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }
    }
}
