<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 2.50, 'stock' => 20],
            ['name' => 'Pen', 'price' => 1.00, 'stock' => 50],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 40],
            ['name' => 'Ruler', 'price' => 1.50, 'stock' => 15],
            ['name' => 'Marker', 'price' => 3.00, 'stock' => 30],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}