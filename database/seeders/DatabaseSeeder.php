<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Owner
        User::updateOrCreate(
            ['email' => 'admin@sptrditz.com'],
            [
                'name' => 'Admin SPTRDITZ',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Sample Products
        $products = [
            [
                'name' => 'SPTRDITZ Signature Graphic Tee',
                'slug' => 'sptrditz-signature-graphic-tee',
                'description' => 'Heavyweight cotton graphic t-shirt crafted for everyday comfort and contemporary street aesthetic.',
                'price' => 185000,
                'category' => 't-shirts',
                'color' => 'Black',
                'image' => 'product-1.png',
                'stock' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Boxy Heavy Tee',
                'slug' => 'sptrditz-boxy-heavy-tee',
                'description' => 'Drop-shoulder boxy fit silhouette engineered with high-density ribbed collar.',
                'price' => 195000,
                'category' => 'boxy-tees',
                'color' => 'Washed Grey',
                'image' => 'product-2.png',
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Industrial Workshirt',
                'slug' => 'sptrditz-industrial-workshirt',
                'description' => 'Classic utilitarian workshirt featuring reinforced stitching and custom metal buttons.',
                'price' => 320000,
                'category' => 'workshirts',
                'color' => 'Navy',
                'image' => 'product-3.png',
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Wide Loose Jeans',
                'slug' => 'sptrditz-wide-loose-jeans',
                'description' => 'Premium 14oz non-stretch denim with relaxed wide-leg profile and subtle distressing.',
                'price' => 380000,
                'category' => 'jeans',
                'color' => 'Deep Indigo',
                'image' => 'product-4.png',
                'stock' => 25,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
