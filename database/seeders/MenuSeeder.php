<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Rice & Biryani' => [
                ['name' => 'Chicken Sindhi Biryani', 'unit' => 'Per KG', 'price' => 1400],
                ['name' => 'Mutton Dum Biryani', 'unit' => 'Per KG', 'price' => 2800],
                ['name' => 'Beef Yakhni Pulao', 'unit' => 'Per KG', 'price' => 1900],
                ['name' => 'Chana Pulao', 'unit' => 'Per KG', 'price' => 1100],
            ],
            'Karahi & Salan' => [
                ['name' => 'Chicken Qorma', 'unit' => 'Per KG', 'price' => 1600],
                ['name' => 'Mutton Qorma', 'unit' => 'Per KG', 'price' => 3200],
                ['name' => 'Chicken Karahi', 'unit' => 'Per KG', 'price' => 1800],
                ['name' => 'Beef Nihari', 'unit' => 'Per KG', 'price' => 2100],
            ],
            'BBQ & Starters' => [
                ['name' => 'Chicken Tikka (Quarter)', 'unit' => 'Per Piece', 'price' => 380],
                ['name' => 'Seekh Kabab (Beef)', 'unit' => 'Per Piece', 'price' => 160],
                ['name' => 'Chicken Malai Boti', 'unit' => 'Per KG', 'price' => 2400],
            ],
            'Desserts & Sweets' => [
                ['name' => 'Gajar Ka Halwa', 'unit' => 'Per KG', 'price' => 1500],
                ['name' => 'Zarda (Mutanjan)', 'unit' => 'Per KG', 'price' => 1300],
                ['name' => 'Kheer / Firni', 'unit' => 'Per KG', 'price' => 1200],
            ],
            'Breads & Sides' => [
                ['name' => 'Roghni Naan / Taftan', 'unit' => 'Per Piece', 'price' => 60],
                ['name' => 'Raita & Fresh Salad', 'unit' => 'Per Serving', 'price' => 80],
                ['name' => 'Cold Drinks (1.5L)', 'unit' => 'Per Piece', 'price' => 220],
            ],
            'Catering Packages & Services' => [
                ['name' => 'Standard Wedding Per Head Menu', 'unit' => 'Per Person', 'price' => 1650],
                ['name' => 'Crockery & Waiter Service', 'unit' => 'Per Person', 'price' => 250],
            ],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = MenuCategory::query()->firstOrCreate(
                ['name' => $categoryName],
                ['is_active' => true]
            );

            foreach ($items as $item) {
                MenuItem::query()->firstOrCreate(
                    [
                        'menu_category_id' => $category->id,
                        'name' => $item['name'],
                    ],
                    [
                        'unit' => $item['unit'],
                        'default_price' => $item['price'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
