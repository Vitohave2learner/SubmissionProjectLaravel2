<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penjualan;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Water Gun',
                'code' => 'TOY#WG01',
                'category' => 'Water Games',
                'price' => 100,
                'stock_count' => 1000,
            ],
            [
                'name' => 'Word Puzzles',
                'code' => 'TOY#PZ01',
                'category' => 'Puzzles',
                'price' => 200,
                'stock_count' => 200,
            ],
            [
                'name' => 'Basket Ball',
                'code' => 'TOY#BB01',
                'category' => 'Outdoor Toys',
                'price' => 2000,
                'stock_count' => 500,
            ],
        ];

        foreach ($data as $item) {
            Penjualan::create($item);
        }
    }
}