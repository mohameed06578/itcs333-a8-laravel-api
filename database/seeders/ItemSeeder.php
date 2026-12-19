<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 1.5, 'stock' => 20],
            ['name' => 'Pen', 'price' => 0.25, 'stock' => 50],
            ['name' => 'Pencil', 'price' => 0.15, 'stock' => 30],
            ['name' => 'Eraser', 'price' => 0.1, 'stock' => 15],
            ['name' => 'Ruler', 'price' => 0.5, 'stock' => 10],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}