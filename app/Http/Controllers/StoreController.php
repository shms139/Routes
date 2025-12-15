<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
       // دالة لإنشاء الطلبية
    public function store(Request $request)
    {
      //  $validated = $request->validate([
//            'id' => 'required|string',
//            'order_items' => 'required|array',
//            'order_items.*.product_name' => 'required|string',
//            'order_items.*.quantity' => 'required|integer|min:1',
//            'order_items.*.store_name' => 'required|string',
//        ]);
        $product = [];
        $username_id = $request->username_id;
        $product_id = $request->product_id;
        $order_id = $request->order_id;
        $status = $request->status;
            $request->validate([
                // "user_id"=>1,  //["required"],
                "product"=>["array",'present'],
                'product.*.product_name' =>['required'],//'unique:names'
                "product.*.store_name"=>['required'],
                'product.*.quantity'=>['required'],
                "product_id"=>["required"],
              "status"=>["required"]
              //  "order_id" =>["required"]
            ]);
            foreach ($request['product'] as $product)
            {
                $product_name = $product['product_name'];
                $store_name = $product['store_name'];
                $quantity = $product['quantity'];
             //   $user_id = 1;//$request['user_id'];
            }
            $order =Order::query()->create([
                "username_id"=>$username_id,
                "status"=>$status,
            ]);
            $order2 = OrderProduct::query()->create([
                "product_name"=> $product_name,
                "store_name"  => $store_name,
                "quantity"    => $quantity,
                "order_id"    => $order_id,
                "product_id"  => $product_id
                ]);

        return response()->json(['message' => 'تم إضافة الطلب بنجاح', 'data' => $request["product"]], 201);
// or instead of $request['product'] can write $product only but between one object not all of  object of product

    }
//        $StoreOrder = Order::query()->create([
//
//        ]);
//        return response()->json([
//            "status"=>200,
//            'data'=>$request,
//            'message'=>"the order is stored successfuly"
//        ]);


}
