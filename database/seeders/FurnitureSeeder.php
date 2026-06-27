<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FurnitureSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('furnitures')->insert([

            [
                'name' => 'Sofa Modern',
                'category' => 'Sofa',
                'material' => 'Kulit',
                'price' => 3500000,
                'dimensions' => '200 x 90 cm',
                'image' => 'sofa.jpg',
            ],

            [
                'name' => 'Meja Makan',
                'category' => 'Meja',
                'material' => 'Kayu Jati',
                'price' => 2500000,
                'dimensions' => '180 x 80 cm',
                'image' => 'meja.jpg',
            ],

            [
                'name' => 'Lemari Pakaian',
                'category' => 'Lemari',
                'material' => 'Kayu Mahoni',
                'price' => 4000000,
                'dimensions' => '220 x 150 cm',
                'image' => 'lemari.jpg',
            ]

        ]);
    }
}