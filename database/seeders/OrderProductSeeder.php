<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pr2 = [1,1,2];
        $pr3 = [2,1,1];
        //  $pr1 = ['TRUE','TRUE','TRUE'];

        for ($i = 0; $i < 3; $i++) {
            // $status = filter_var($pr1[$i], FILTER_VALIDATE_BOOLEAN);
            OrderProduct::query()->create([
                'order_id' => $pr2[$i],
                'product_id' => $pr3[$i],
                // 'status'   => $pr1[$i],
                'store_name' => fake()->name(),
                "product_name"=> fake()->name(),
                "quantity"=> fake()->numberBetween($int=5,$int2=10),
            ]);
        }
    }
}
