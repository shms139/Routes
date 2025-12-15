<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pr4 = ["FIRSTstores", 'TWICEstore','THIRDstore'];
       // $pr5 =['10','5',"7"];
        $pr6 = ["very big", 'its empty', 'open in satarday'];
        for ($i = 0; $i < 3; $i++) {
            Store::query()->create([
                'nameStores' => $pr4[$i],
                'description'=>$pr6[$i],
 //               "quantityINstore"=>$pr5[$i]
            ]);
        }

//
//        $pr3 = ["EGGS", 'MILK', 'يقطين'];
//        for ($i = 0; $i < 3; $i++) {
//            Store::query()->create([
//                'nameOfProducts' => $pr3[$i]
//            ]);
//        }
//        $pr4 = ["FIRSTstores", 'TWICEstore','THIRDstore'];
//        for ($i = 0; $i < 3; $i++) {
//            Store::query()->create([
//                'nameStores' => $pr4[$i]
//            ]);
 //       }




    }
}
