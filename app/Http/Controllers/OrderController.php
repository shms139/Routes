<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;

//use http\Client\Curl\User;
use http\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\returnValue;

class OrderController extends Controller
{
    public function index()// Relationship one to many between user -> order
    {
        $user = User::all();//find(1);
        return $user->order;//dd();
        //        $order= Order::find(1);
//        return  $order->user;
    }


    public function index2()        //Relationship order with store
    {

          $store = Store::all();
          return  $store;//->order;
//        $order = Order::all();
//        return $order->stores;
    }
    public function index1()
    {
        $product = Product::all();//find(1);
        return $product;
    }


    public function search(){
        $prod = Product::query();

        // البحث بناءً على الحقول المختلفة
        if (request('term')) {
            $prod->where(function($query) {
                $query->where('product_name', 'LIKE', '%' . request('term') . '%')
                    ->orWhere('store_name', 'LIKE', '%' . request('term') . '%');
            });
        }
        // ترتيب المنتجات حسب id من الأحدث إلى الأقدم
        return $prod->orderBy('id', 'DESC')->get(); // تأكد من استرجاع النتائج باستخدام `get()`
    }


    public function show($id){ // اختيار منتج معين لرؤية تفاصيله

        $produ = Product::where("id",$id)->get();
        //    dd($produ);
        return response()->json([  //$this->sendResponse($produ,200);
                'success' => true,
                'data'    => $produ,
                'message' => " The details of this product ",
        ]);
//         foreach($products as $pro)
//         {

//         }
//  $product = Drug::find($request->id);
//  $quall = Quality::where("id",$request->quality_id)->show()->quality; // get  use for coloumn->error

//  dd($quall);

//  $qual= Quality::where('id' ,"=", $quall)->get()->quality;
//  $id_q = Quality::Where("id",$product->quality_id)->get()->quality;

        // dd($qual);

//  $res =[
//     "name"=> $product->name,
//     "quality"=> $quall,//$product->quality,
//     //"price"=>$product->price,
//     "nameTrait"=>$product->nameTrait,
//     "company"=>$product->company,
//      "price"=>$product->price,
//     "dateFinish"=>$product->dateFinish
//  ];
// return $this->sendResponse($res,200);

    }

    // تأكد من أن هذه الدالة داخل الكلاس
    public function index_all_order_for_authUser()
    {
        // إذا كنت تريد التحقق من وجود المستخدم المُصادق عليه يمكنك إلغاء تعليق هذه الأسطر:
        // if (auth()->check()) {
        //    التحقق من المستخدم المُصادق عليه

        // الحصول على جميع الطلبات للمستخدم الحالي، مرتبة حسب اسم المنتج واسم المتجر
        $orders = auth()->user()->orders()->get();//->orderBy('product_name', 'store_name')

        // إرجاع الطلبات
        return $orders;
    }

    // return $orders();//->route('login')->with('error', 'يجب أن تسجل الدخول أولاً');




        //  ::where("user")ss
      //  $user = User::auth()->user();
        // $user=Auth::user();


// التحقق إذا كان المستخدم مسجل دخول
//        if (!$user) {
//            return $this->sendError('Unauthorized', 'You need to log in first.');
//        }

     // $allOrderFORuser = Order::where('user_id', '=', optional($user)->id)->get();// optioal : if not exist user send error
            //$allOrdersForUser = Order::where('user_id', $user->id)->get();

        // if ( $user==null || $user->id==null)
        //     return $this->sendError('invalid input','the user is not found' );

    //   t2 = Order::where("username" , $t1)->get();
    //   $t1= OrderProduct::where("order_id" ,"=",$order->id)->get();
     //   foreach ($allOrderFORuser as $item)
//        {
//            $res ->push(User::find($item->order_id));
//        }
//        return response()->json([
//            "status"=>200,
//            'data'=>$allOrderFORuser,
//            'message'=>"this is all orders for his "
//        ]);
//    }

    public function cancel($id)// إلغاء الطلبية
    {
        // التحقق إذا كان المستخدم هو صاحب الطلب
        $order = auth()->user()->orders()->findOrFail($id);

        // التأكد من أن حالة الطلب تسمح بالإلغاء (مثلًا حالة "معلق" أو "قيد التحضير")
        if ($order->status == 'until') {
            // تغيير حالة الطلب إلى "مُلغى"
            $order->update(['status' => 'cansled']);

            return redirect()->route('orders.index')->with('success', 'تم إلغاء الطلب بنجاح.');
        }

        return redirect()->route('orders.index')->with('error', 'الطلب ما زال موجودا');
    }


}


