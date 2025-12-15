<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $pr3 = ['pause', 'until', 'ok'];
        for ($i = 0; $i < 3; $i++) {
            Order::query()->create([
                "status" => $pr3[$i],
                //   'username' => fake()->name(),
                // 'store_name' => fake()->name(),
                //  "product_name"=> fake()->name(),
                //  "quantity"=> fake()->numberBetween($int=5,$int2=10),
                "username_id" => fake()->numberBetween($int = 1, $int2 = 2)
            ]);
        }
    }
}
