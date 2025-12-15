<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pr2 = ["GOOD", 'EXCELINT', 'VERYGOOD'];
        $pr = ['ONCEcompany', 'TWICEcompany', 'THIRDcompany'];
        $pr3 = ["EGGS", 'MILK', 'يقطين'];
        $pr4 = [1000,5000,3000];
        $pr5 = [1,2,3];
        for ($i = 0; $i < 3; $i++) {
            Product::query()->create([
                'company' => $pr[$i],
                "product_quality" =>$pr2[$i],
                "price"=>$pr4[$i],
                "product_name" =>$pr3[$i],
                "store_id"=>"2"
            ]);
        }
//        $pr2 = ['3', '10', "5", '7'];
//        for ($i = 0; $i < 4; $i++) {
//            Product::query()->create([
//                'quantityOfPRODUCT' => $pr2[$i]
//            ]);
//        }


    }
}
