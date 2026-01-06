<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::truncate();

        $collections = [
            'Cushion' => $this->cushionDefinitions(),
            'Lip Tint' => $this->lipTintDefinitions(),
            'Blush' => $this->blushDefinitions(),
        ];

        $records = [];
        $timestamp = Carbon::now();
        $sequence = 0;

        foreach ($collections as $category => $definitions) {
            $products = $this->expandDefinitions($definitions, $category, 50);

            foreach ($products as $product) {
                $records[] = [
                    'id'          => (string) Str::uuid(),
                    'nama_produk' => $product['nama_produk'],
                    'kategori'    => $product['kategori'],
                    'harga'       => $product['harga'],
                    'stok'        => $product['stok'],
                    'created_at'  => $timestamp->copy()->subMinutes($sequence++),
                ];
            }
        }

        Produk::insert($records);
    }

    private function expandDefinitions(array $definitions, string $category, int $target): array
    {
        $items = [];

        foreach ($definitions as $definition) {
            foreach ($definition['variants'] as $variant) {
                $items[] = [
                    'nama_produk' => "{$definition['brand']} {$definition['product']} - {$variant['label']}",
                    'kategori'    => $category,
                    'harga'       => $variant['price'],
                    'stok'        => $variant['stock'],
                ];
            }
        }

        return array_slice($items, 0, $target);
    }

    private function cushionDefinitions(): array
    {
        return [
            [
                'brand' => 'Jung Saem Mool',
                'product' => 'Essential Skin Nuder Cushion',
                'variants' => [
                    ['label' => 'Rose Ivory', 'price' => 690000, 'stock' => 42],
                    ['label' => 'Porcelain', 'price' => 690000, 'stock' => 36],
                    ['label' => 'Light', 'price' => 690000, 'stock' => 44],
                    ['label' => 'Medium', 'price' => 690000, 'stock' => 38],
                    ['label' => 'Sand', 'price' => 690000, 'stock' => 31],
                    ['label' => 'Tan', 'price' => 690000, 'stock' => 27],
                ],
            ],
            [
                'brand' => 'Hera',
                'product' => 'Black Cushion SPF34',
                'variants' => [
                    ['label' => '17N Ivory', 'price' => 720000, 'stock' => 40],
                    ['label' => '21C1 Rose Vanilla', 'price' => 720000, 'stock' => 32],
                    ['label' => '21N1 Vanilla', 'price' => 720000, 'stock' => 28],
                    ['label' => '23N1 Beige', 'price' => 720000, 'stock' => 29],
                    ['label' => '25N1 Amber', 'price' => 720000, 'stock' => 18],
                ],
            ],
            [
                'brand' => 'Laneige',
                'product' => 'Neo Cushion Glow',
                'variants' => [
                    ['label' => '17N Ivory', 'price' => 620000, 'stock' => 46],
                    ['label' => '21B Pink', 'price' => 620000, 'stock' => 40],
                    ['label' => '21N Beige', 'price' => 620000, 'stock' => 34],
                    ['label' => '23N Sand', 'price' => 620000, 'stock' => 37],
                    ['label' => '25N Tan', 'price' => 620000, 'stock' => 26],
                ],
            ],
            [
                'brand' => 'Espoir',
                'product' => 'Pro Tailor Be Glow Cushion',
                'variants' => [
                    ['label' => 'Pure 13', 'price' => 510000, 'stock' => 33],
                    ['label' => 'Ivory 18', 'price' => 510000, 'stock' => 36],
                    ['label' => 'Petal 21', 'price' => 510000, 'stock' => 30],
                    ['label' => 'Beige 23', 'price' => 510000, 'stock' => 28],
                    ['label' => 'Tan 25', 'price' => 510000, 'stock' => 22],
                ],
            ],
            [
                'brand' => 'Clio',
                'product' => 'Kill Cover Mesh Glow Cushion',
                'variants' => [
                    ['label' => '02 Lingerie', 'price' => 480000, 'stock' => 50],
                    ['label' => '03 Linen', 'price' => 480000, 'stock' => 42],
                    ['label' => '04 Ginger', 'price' => 480000, 'stock' => 30],
                    ['label' => '05 Sand', 'price' => 480000, 'stock' => 27],
                ],
            ],
            [
                'brand' => 'Moonshot',
                'product' => 'Micro Settingfit Cushion',
                'variants' => [
                    ['label' => '101 Ivory', 'price' => 390000, 'stock' => 55],
                    ['label' => '201 Beige', 'price' => 390000, 'stock' => 48],
                    ['label' => '301 Honey', 'price' => 390000, 'stock' => 30],
                ],
            ],
            [
                'brand' => 'Amorepacific',
                'product' => 'Time Response Skin Reserve Cushion',
                'variants' => [
                    ['label' => '102 Light', 'price' => 1500000, 'stock' => 16],
                    ['label' => '204 Medium', 'price' => 1500000, 'stock' => 14],
                    ['label' => '206 Tan', 'price' => 1500000, 'stock' => 10],
                ],
            ],
            [
                'brand' => 'Sulwhasoo',
                'product' => 'Perfecting Cushion',
                'variants' => [
                    ['label' => 'No.13 Light Pink', 'price' => 990000, 'stock' => 24],
                    ['label' => 'No.17 Light Beige', 'price' => 990000, 'stock' => 28],
                    ['label' => 'No.23 Medium Beige', 'price' => 990000, 'stock' => 30],
                    ['label' => 'No.25 Deep Beige', 'price' => 990000, 'stock' => 18],
                    ['label' => 'No.27 Honey', 'price' => 990000, 'stock' => 17],
                ],
            ],
            [
                'brand' => 'Nacific',
                'product' => 'Fresh Herb Origin Cushion',
                'variants' => [
                    ['label' => '#21 Vanilla', 'price' => 350000, 'stock' => 43],
                    ['label' => '#23 Sand', 'price' => 350000, 'stock' => 39],
                ],
            ],
            [
                'brand' => 'TIRTIR',
                'product' => 'Mask Fit Red Cushion',
                'variants' => [
                    ['label' => '17C Porcelain', 'price' => 430000, 'stock' => 51],
                    ['label' => '21N Ivory', 'price' => 430000, 'stock' => 45],
                    ['label' => '23N Sand', 'price' => 430000, 'stock' => 38],
                    ['label' => '25N Beige', 'price' => 430000, 'stock' => 26],
                ],
            ],
            [
                'brand' => 'Missha',
                'product' => 'Magic Cushion Cover Lasting',
                'variants' => [
                    ['label' => '#21 Light Beige', 'price' => 250000, 'stock' => 60],
                    ['label' => '#23 Natural Beige', 'price' => 250000, 'stock' => 58],
                    ['label' => '#27 Honey Beige', 'price' => 250000, 'stock' => 41],
                ],
            ],
            [
                'brand' => 'The History of Whoo',
                'product' => 'Gongjinhyang Mi Glow Cushion',
                'variants' => [
                    ['label' => '#01 Bright Ivory', 'price' => 1200000, 'stock' => 20],
                    ['label' => '#02 Royal Beige', 'price' => 1200000, 'stock' => 18],
                    ['label' => '#03 Elegant Sand', 'price' => 1200000, 'stock' => 15],
                ],
            ],
        ];
    }

    private function lipTintDefinitions(): array
    {
        return [
            [
                'brand' => 'Amuse',
                'product' => 'Dew Tint',
                'variants' => [
                    ['label' => '#01 Seoul Girl', 'price' => 320000, 'stock' => 60],
                    ['label' => '#02 Young Beige', 'price' => 320000, 'stock' => 54],
                    ['label' => '#03 Fig Dew', 'price' => 320000, 'stock' => 47],
                    ['label' => '#04 Love Dew', 'price' => 320000, 'stock' => 40],
                    ['label' => '#05 Hipjiro', 'price' => 320000, 'stock' => 42],
                    ['label' => '#06 Seoul Sangria', 'price' => 320000, 'stock' => 34],
                    ['label' => '#07 Mellow Dew', 'price' => 320000, 'stock' => 29],
                    ['label' => '#08 Velvet Coral', 'price' => 320000, 'stock' => 25],
                ],
            ],
            [
                'brand' => 'Rom&nd',
                'product' => 'Glasting Water Tint',
                'variants' => [
                    ['label' => '#01 Coral Mist', 'price' => 150000, 'stock' => 65],
                    ['label' => '#02 Red Drop', 'price' => 150000, 'stock' => 70],
                    ['label' => '#03 Brick River', 'price' => 150000, 'stock' => 64],
                    ['label' => '#04 Vintage Ocean', 'price' => 150000, 'stock' => 52],
                    ['label' => '#05 Rose Splash', 'price' => 150000, 'stock' => 48],
                ],
            ],
            [
                'brand' => '3CE',
                'product' => 'Blur Water Tint',
                'variants' => [
                    ['label' => '#City Mauve', 'price' => 285000, 'stock' => 44],
                    ['label' => '#Macaron Red', 'price' => 285000, 'stock' => 42],
                    ['label' => '#Coral Moon', 'price' => 285000, 'stock' => 33],
                    ['label' => '#Double Wind', 'price' => 285000, 'stock' => 31],
                    ['label' => '#Pink Guava', 'price' => 285000, 'stock' => 28],
                ],
            ],
            [
                'brand' => 'Peripera',
                'product' => 'Ink Mood Glowy Tint',
                'variants' => [
                    ['label' => '#01 Best Beige Menu', 'price' => 145000, 'stock' => 68],
                    ['label' => '#02 Coral In Bloom', 'price' => 145000, 'stock' => 60],
                    ['label' => '#03 Rose In Mind', 'price' => 145000, 'stock' => 55],
                    ['label' => '#04 Pink Youth', 'price' => 145000, 'stock' => 52],
                    ['label' => '#05 Cherry So What', 'price' => 145000, 'stock' => 40],
                ],
            ],
            [
                'brand' => 'Etude',
                'product' => 'Fixing Tint',
                'variants' => [
                    ['label' => '#01 Analog Rose', 'price' => 190000, 'stock' => 57],
                    ['label' => '#02 Vintage Red', 'price' => 190000, 'stock' => 53],
                    ['label' => '#03 Mellow Peach', 'price' => 190000, 'stock' => 48],
                    ['label' => '#04 Ginger Milk Tea', 'price' => 190000, 'stock' => 41],
                    ['label' => '#05 Midnight Mauve', 'price' => 190000, 'stock' => 37],
                ],
            ],
            [
                'brand' => 'Hera',
                'product' => 'Sensual Spicy Nude Gloss',
                'variants' => [
                    ['label' => '#422 Lingerie', 'price' => 410000, 'stock' => 26],
                    ['label' => '#452 Gossip', 'price' => 410000, 'stock' => 24],
                    ['label' => '#462 Hippie', 'price' => 410000, 'stock' => 20],
                ],
            ],
            [
                'brand' => 'Innisfree',
                'product' => 'Dewy Tint Lip Balm',
                'variants' => [
                    ['label' => '#01 Dewy Plum', 'price' => 180000, 'stock' => 49],
                    ['label' => '#02 Dewy Rose', 'price' => 180000, 'stock' => 44],
                    ['label' => '#03 Dewy Fig', 'price' => 180000, 'stock' => 41],
                    ['label' => '#04 Dewy Pink', 'price' => 180000, 'stock' => 38],
                ],
            ],
            [
                'brand' => 'Aritaum',
                'product' => 'Water Glaze Tint',
                'variants' => [
                    ['label' => '#01 Peach Crush', 'price' => 160000, 'stock' => 36],
                    ['label' => '#02 Milk Berry', 'price' => 160000, 'stock' => 34],
                    ['label' => '#03 Dewy Fig', 'price' => 160000, 'stock' => 33],
                    ['label' => '#04 Berry Smoothie', 'price' => 160000, 'stock' => 31],
                ],
            ],
            [
                'brand' => 'Merzy',
                'product' => 'Aurora Dewy Tint',
                'variants' => [
                    ['label' => '#Mauve Shower', 'price' => 120000, 'stock' => 52],
                    ['label' => '#Pink Reef', 'price' => 120000, 'stock' => 48],
                    ['label' => '#Amber Wave', 'price' => 120000, 'stock' => 44],
                    ['label' => '#Brick River', 'price' => 120000, 'stock' => 39],
                ],
            ],
            [
                'brand' => 'Unleashia',
                'product' => 'Glitterpedia Lip Balm',
                'variants' => [
                    ['label' => '#Nude Scene', 'price' => 210000, 'stock' => 33],
                    ['label' => '#Pink Scene', 'price' => 210000, 'stock' => 29],
                    ['label' => '#Brick Scene', 'price' => 210000, 'stock' => 25],
                ],
            ],
            [
                'brand' => 'Dasique',
                'product' => 'Water Gloss Tint',
                'variants' => [
                    ['label' => '#01 Dewy Nude', 'price' => 235000, 'stock' => 37],
                    ['label' => '#02 Rose Milk', 'price' => 235000, 'stock' => 35],
                    ['label' => '#03 Coral Ring', 'price' => 235000, 'stock' => 33],
                    ['label' => '#04 Plum Wine', 'price' => 235000, 'stock' => 30],
                ],
            ],
            [
                'brand' => 'Holika Holika',
                'product' => 'Heart Crush Glow Tint',
                'variants' => [
                    ['label' => '#CR02 Coral Yogurt', 'price' => 170000, 'stock' => 42],
                    ['label' => '#PK01 Rose Stream', 'price' => 170000, 'stock' => 40],
                    ['label' => '#RD02 Jam Sangria', 'price' => 170000, 'stock' => 37],
                ],
            ],
        ];
    }

    private function blushDefinitions(): array
    {
        return [
            [
                'brand' => 'Hince',
                'product' => 'True Dimension Glow Cheek',
                'variants' => [
                    ['label' => 'Muse Pink', 'price' => 420000, 'stock' => 38],
                    ['label' => 'Melting Coral', 'price' => 420000, 'stock' => 35],
                    ['label' => 'Soft Berry', 'price' => 420000, 'stock' => 34],
                    ['label' => 'Warm Sand', 'price' => 420000, 'stock' => 29],
                    ['label' => 'Gentle Blossom', 'price' => 420000, 'stock' => 28],
                    ['label' => 'Blushing Beige', 'price' => 420000, 'stock' => 31],
                ],
            ],
            [
                'brand' => 'Rom&nd',
                'product' => 'Better Than Cheek',
                'variants' => [
                    ['label' => '#01 Odi Milk', 'price' => 185000, 'stock' => 50],
                    ['label' => '#02 Peach Chip', 'price' => 185000, 'stock' => 48],
                    ['label' => '#03 Blueberry Chip', 'price' => 185000, 'stock' => 44],
                    ['label' => '#04 Fig Chip', 'price' => 185000, 'stock' => 43],
                    ['label' => '#05 Cherry Chip', 'price' => 185000, 'stock' => 40],
                ],
            ],
            [
                'brand' => '3CE',
                'product' => 'Mood Recipe Face Blush',
                'variants' => [
                    ['label' => '#Mono Pink', 'price' => 320000, 'stock' => 32],
                    ['label' => '#Rose Beige', 'price' => 320000, 'stock' => 31],
                    ['label' => '#Nude Peach', 'price' => 320000, 'stock' => 28],
                    ['label' => '#Soft Brown', 'price' => 320000, 'stock' => 24],
                    ['label' => '#City Mauve', 'price' => 320000, 'stock' => 25],
                ],
            ],
            [
                'brand' => 'Peripera',
                'product' => 'Pure Blushed Sunshine Cheek',
                'variants' => [
                    ['label' => '#05 Apricot Peach', 'price' => 135000, 'stock' => 57],
                    ['label' => '#07 Rosy Nude', 'price' => 135000, 'stock' => 52],
                    ['label' => '#08 Sunny Coral', 'price' => 135000, 'stock' => 49],
                    ['label' => '#10 Shy Pink', 'price' => 135000, 'stock' => 47],
                    ['label' => '#11 Milky Peach', 'price' => 135000, 'stock' => 40],
                ],
            ],
            [
                'brand' => 'Etude',
                'product' => 'Lovely Cookie Blusher',
                'variants' => [
                    ['label' => '#PK004', 'price' => 120000, 'stock' => 53],
                    ['label' => '#OR201', 'price' => 120000, 'stock' => 51],
                    ['label' => '#PK002', 'price' => 120000, 'stock' => 48],
                    ['label' => '#PP501', 'price' => 120000, 'stock' => 45],
                ],
            ],
            [
                'brand' => 'NAMING',
                'product' => 'Playful Jelly Blusher',
                'variants' => [
                    ['label' => '#Hold On', 'price' => 265000, 'stock' => 34],
                    ['label' => '#Impromptu', 'price' => 265000, 'stock' => 30],
                    ['label' => '#Cheerful', 'price' => 265000, 'stock' => 29],
                    ['label' => '#Wild', 'price' => 265000, 'stock' => 27],
                ],
            ],
            [
                'brand' => 'WAKEMAKE',
                'product' => 'Water Blurring Fixing Blusher',
                'variants' => [
                    ['label' => '#01 Pink Dive', 'price' => 210000, 'stock' => 42],
                    ['label' => '#02 Coral Drop', 'price' => 210000, 'stock' => 39],
                    ['label' => '#03 Berry Foam', 'price' => 210000, 'stock' => 36],
                    ['label' => '#04 Latte Mocha', 'price' => 210000, 'stock' => 33],
                ],
            ],
            [
                'brand' => 'Aritaum',
                'product' => 'Cheek Blur',
                'variants' => [
                    ['label' => '#Coral Festival', 'price' => 160000, 'stock' => 38],
                    ['label' => '#Lavender Breeze', 'price' => 160000, 'stock' => 35],
                    ['label' => '#Rosy Wave', 'price' => 160000, 'stock' => 33],
                    ['label' => '#Peach Echo', 'price' => 160000, 'stock' => 32],
                ],
            ],
            [
                'brand' => 'Rarekind',
                'product' => 'Mini Album II Mix & Match',
                'variants' => [
                    ['label' => '#O2 Peach Mix', 'price' => 340000, 'stock' => 28],
                    ['label' => '#O3 Strawberry Mix', 'price' => 340000, 'stock' => 26],
                    ['label' => '#O4 Rose Mix', 'price' => 340000, 'stock' => 24],
                ],
            ],
            [
                'brand' => 'Too Cool For School',
                'product' => 'Artclass By Rodin Blusher',
                'variants' => [
                    ['label' => '#De Peche', 'price' => 275000, 'stock' => 40],
                    ['label' => '#De Rose', 'price' => 275000, 'stock' => 36],
                    ['label' => '#De Coral', 'price' => 275000, 'stock' => 33],
                ],
            ],
            [
                'brand' => 'Mamonde',
                'product' => 'Flower Pop Blusher',
                'variants' => [
                    ['label' => '#01 Narcissus', 'price' => 210000, 'stock' => 44],
                    ['label' => '#02 Creamy Peach', 'price' => 210000, 'stock' => 42],
                    ['label' => '#03 Camelia', 'price' => 210000, 'stock' => 39],
                    ['label' => '#04 Morning Dew', 'price' => 210000, 'stock' => 36],
                ],
            ],
            [
                'brand' => "I'm Meme",
                'product' => "I'm Afternoon Tea Blusher",
                'variants' => [
                    ['label' => '#01 Rose Tea', 'price' => 155000, 'stock' => 38],
                    ['label' => '#02 Nude Tea', 'price' => 155000, 'stock' => 36],
                    ['label' => '#03 Berry Tea', 'price' => 155000, 'stock' => 34],
                ],
            ],
            [
                'brand' => 'VT Cosmetics',
                'product' => 'Pro Glowy Cheek',
                'variants' => [
                    ['label' => '#Coral Cloud', 'price' => 230000, 'stock' => 31],
                    ['label' => '#Rose Berry', 'price' => 230000, 'stock' => 29],
                    ['label' => '#Tea Brown', 'price' => 230000, 'stock' => 27],
                ],
            ],
        ];
    }
}
