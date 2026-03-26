<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('products')->insert([
      ['name' => 'Smartphone', 'category_id' => 1, 'price' => 699.99],
      ['name' => 'Laptop', 'category_id' => 1, 'price' => 1299.99],
      ['name' => 'Novel', 'category_id' => 2, 'price' => 19.99],
      ['name' => 'T-shirt', 'category_id' => 3, 'price' => 9.99],
      ['name' => 'Blender', 'category_id' => 4, 'price' => 49.99],
      ['name' => 'Action Figure', 'category_id' => 5, 'price' => 24.99],
    ]);
  }
}
