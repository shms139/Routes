<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::get('/index2',[OrderController::class,'index2']);
Route::get('/index1',[OrderController::class,'index1']);
Route::get('/search', [OrderController::class, 'search']);
Route::post('/store', [StoreController::class, 'store']);

Route::get("details/{id}",[OrderController::class,"show"]);
Route::get('/indesxALLorder', [OrderController::class, 'indesxALLorder']);
//Route::middleware('auth')->get('/index_all_order_for_authUser', [OrderController::class, 'index'];)//->name('orders.index');
Route::get('/cancel/{id}', [OrderController::class, 'cancel']);


Route::middleware("auth:sanctum")->group(function(){
Route::get('/logout',[AuthController::class,'logout']);
    Route::get('index_all_order_for_authUser',[OrderController::class, "index_all_order_for_authUser"]);

   // Route::prefix('prodSTO')->group(function (){
      //  Route::post('/store',[OrderController::class,"store"]);
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
