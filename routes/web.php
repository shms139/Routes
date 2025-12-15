<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// راوت كيت يعني خدني ل 


// Route::get('usersNAME',function (){   // اسم يللي يروح يزوره , ويعمل شو 
//     return view('usersNAME');
     //أما اذا بدك تطلع الكلمة المستخدم مو الصفحة ف
//     return 'usersNAME';
// });

// بالبوست لازم تكون حامل بيانات

        // Route::Post('usersNAME',function (){ // لازم يكون لإرسال بيانات البوست وإلا خطا 
        // return view('usersNAME');
        // });

 Route::get('usersNAME/{last_name}',function(string $last_name){//ممكن ما تحدد النوع مهما كان إقبل    ,هي انو معها متغير بارامتر
     if ($last_name == "college"){
         return "I love you & you are admin";}//. return view("/adminpage")
         else{// يعني زر صفحة هي واحمل بايدك متغير وإلا لن تصل اليها 
        return view ("/usersNAME");
     }
     return $last_name;
});