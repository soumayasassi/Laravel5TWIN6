<?php

namespace Database\Seeders;


use App\Models\Catalogue;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Product::factory(50)->create()->each(function ($product) {
            // Attache aléatoirement 1 à 3 catalogues
            $catalogues = Catalogue::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $product->catalogues()->attach($catalogues);
        });
    }
}
