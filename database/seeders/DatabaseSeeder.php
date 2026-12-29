<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Look;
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

        // Remove legacy placeholder dummy products so only authentic SPTRDITZ articles remain active
        Product::query()
            ->whereIn('slug', [
                'sptrditz-signature-graphic-tee',
                'sptrditz-boxy-heavy-tee',
                'sptrditz-industrial-workshirt',
                'sptrditz-wide-loose-jeans',
            ])
            ->delete();

        // Authentic SPTRDITZ Collection Products
        $products = [
            [
                'name' => 'SPTRDITZ Cyber Chrome Blue Boxy Tee (Drop 01)',
                'slug' => 'sptrditz-cyber-chrome-blue-boxy-tee',
                'tier_label' => 'limited',
                'is_new' => true,
                'description' => 'Article 001 flagship heavyweight boxy tee featuring metallic blue-chrome cyber typography on the chest and vertical sigil artwork on the back.',
                'price' => 225000,
                'compare_at_price' => 450000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-cyber-chrome-blue-front.webp',
                'image_back' => 'sptrditz-cyber-chrome-blue-back.webp',
                'model_3d' => null,
                'material_tags' => ['cotton-280gsm', 'boxy-fit', 'chrome-plastisol', 'drop-01'],
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Flame Cyber Longsleeve',
                'slug' => 'sptrditz-flame-cyber-longsleeve',
                'tier_label' => 'premium',
                'is_new' => true,
                'description' => 'Heavyweight black longsleeve with Y2K metallic SPTRDITZ chest graphic and twin flame-star prints down both sleeves.',
                'price' => 265000,
                'compare_at_price' => 495000,
                'category' => 'longsleeves',
                'color' => 'Black',
                'image' => 'sptrditz-flame-cyber-longsleeve-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-280gsm', 'longsleeve', 'metallic-ink'],
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Graffiti Pink Longsleeve',
                'slug' => 'sptrditz-graffiti-pink-longsleeve',
                'tier_label' => 'premium',
                'is_new' => false,
                'description' => 'Statement oversized longsleeve featuring bold neon pink graffiti lettering and distressed star accents across the chest.',
                'price' => 265000,
                'compare_at_price' => 495000,
                'category' => 'longsleeves',
                'color' => 'Black',
                'image' => 'sptrditz-graffiti-pink-longsleeve-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-280gsm', 'longsleeve', 'high-density-print'],
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Stay Charged Boxy Tee',
                'slug' => 'sptrditz-stay-charged-boxy-tee',
                'description' => 'Drop-shoulder boxy tee with vibrant neon pink star cluster artwork and "Make noise, stay charged" street typography.',
                'price' => 195000,
                'compare_at_price' => 395000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-stay-charged-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'neon-plastisol'],
                'stock' => 35,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Wired For Chaos Boxy Tee',
                'slug' => 'sptrditz-wired-for-chaos-boxy-tee',
                'description' => 'Boxy heavyweight tee showcasing electric purple spiderweb graphic, chrome butterfly emblem, and "Wired For Chaos" lettering.',
                'price' => 199000,
                'compare_at_price' => 399000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-wired-for-chaos-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'plastisol-print'],
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Leopard Star Boxy Tee',
                'slug' => 'sptrditz-leopard-star-boxy-tee',
                'description' => 'Streetwear boxy silhouette accented with leopard-textured puff SPTRDITZ lettering and crisp white star motifs.',
                'price' => 195000,
                'compare_at_price' => 395000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-leopard-star-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'dtf-hd'],
                'stock' => 28,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Puff Pink Outline Boxy Tee',
                'slug' => 'sptrditz-puff-pink-outline-boxy-tee',
                'description' => 'Boxy heavy cotton tee featuring dimensional hot-pink SPTRDITZ wordmark paired with jagged outline stars.',
                'price' => 195000,
                'compare_at_price' => 395000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-puff-pink-outline-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'puff-print'],
                'stock' => 32,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Puff Pink Solid Boxy Tee',
                'slug' => 'sptrditz-puff-pink-solid-boxy-tee',
                'description' => 'Bold embossed hot-pink puff-print SPTRDITZ emblem with solid star graphics on heavyweight black cotton.',
                'price' => 195000,
                'compare_at_price' => 395000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-puff-pink-solid-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'puff-print'],
                'stock' => 32,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Metal Skull Boxy Tee',
                'slug' => 'sptrditz-metal-skull-boxy-tee',
                'tier_label' => 'exclusive',
                'is_new' => true,
                'description' => 'Dark metal-inspired boxy tee displaying a crowned skull sigil and silver-to-crimson gradient SPTRDITZ crest.',
                'price' => 210000,
                'compare_at_price' => 420000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-metal-skull-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-280gsm', 'boxy-fit', 'plastisol-gradient'],
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Crimson Sigil Boxy Tee',
                'slug' => 'sptrditz-crimson-sigil-boxy-tee',
                'tier_label' => 'limited',
                'is_new' => false,
                'description' => 'Heavyweight black boxy tee with sharp blood-red cyber-metal SPTRDITZ sigil typography.',
                'price' => 210000,
                'compare_at_price' => 420000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-crimson-sigil-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-280gsm', 'boxy-fit', 'plastisol-print'],
                'stock' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Underground Subway Boxy Tee',
                'slug' => 'sptrditz-underground-subway-boxy-tee',
                'description' => 'Monochrome urban boxy tee featuring subway train halftone photography, 2026 underground manifesto, and sharp SPTRDITZ script.',
                'price' => 205000,
                'compare_at_price' => 410000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-underground-subway-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'halftone-plastisol'],
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'SPTRDITZ Bold Distressed Boxy Tee',
                'slug' => 'sptrditz-bold-distressed-boxy-tee',
                'description' => 'Minimal brutalist boxy tee with oversized cracked-white stacked SPTR DITZ chest typography and four-point star emblem.',
                'price' => 189000,
                'compare_at_price' => 379000,
                'category' => 'boxy-tees',
                'color' => 'Black',
                'image' => 'sptrditz-bold-distressed-boxy-tee-front.webp',
                'image_back' => null,
                'model_3d' => null,
                'material_tags' => ['cotton-240gsm', 'boxy-fit', 'cracked-plastisol'],
                'stock' => 45,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }

        // Seed curated "Try the Look" outfit bundles
        $productsBySlug = Product::query()->get()->keyBy('slug');

        $looks = [
            [
                'name' => 'Brutalist Cyber Fit 01',
                'slug' => 'brutalist-cyber-fit-01',
                'model_image' => 'hero-image.webp',
                'description' => 'Kombinasi flagship Drop 01 Cyber Chrome Blue bersama Flame Cyber Longsleeve untuk siluet streetwear berlapis.',
                'is_active' => true,
                'product_slugs' => [
                    'sptrditz-cyber-chrome-blue-boxy-tee',
                    'sptrditz-flame-cyber-longsleeve',
                ],
            ],
            [
                'name' => 'Underground Concrete Fit 02',
                'slug' => 'underground-concrete-fit-02',
                'model_image' => 'about-image.webp',
                'description' => 'Gaya monokrom urban dengan tipografi berani Underground Subway dan Bold Distressed Boxy Tee.',
                'is_active' => true,
                'product_slugs' => [
                    'sptrditz-underground-subway-boxy-tee',
                    'sptrditz-bold-distressed-boxy-tee',
                ],
            ],
            [
                'name' => 'Neon Chaos Street Fit 03',
                'slug' => 'neon-chaos-street-fit-03',
                'model_image' => 'campaign-image.webp',
                'description' => 'Kontras warna neon pink & electric violet untuk statement look penuh energi di malam hari.',
                'is_active' => true,
                'product_slugs' => [
                    'sptrditz-stay-charged-boxy-tee',
                    'sptrditz-wired-for-chaos-boxy-tee',
                    'sptrditz-graffiti-pink-longsleeve',
                ],
            ],
        ];

        foreach ($looks as $lookData) {
            $slugs = $lookData['product_slugs'];
            unset($lookData['product_slugs']);

            $look = Look::updateOrCreate(
                ['slug' => $lookData['slug']],
                $lookData
            );

            $sync = [];
            foreach ($slugs as $idx => $pSlug) {
                $p = $productsBySlug->get($pSlug);
                if ($p !== null) {
                    $sync[$p->id] = ['sort_order' => $idx];
                }
            }

            if ($sync !== []) {
                $look->products()->sync($sync);
            }
        }
    }
}
