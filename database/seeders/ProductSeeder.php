<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create(['nome' => 'Teste', 'marca' => 'Dell', 'numero_serie' => 'ABC123', 'quantidade' => 1, 'preco' => 100.00]);
    }
}
