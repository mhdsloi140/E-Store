<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use  App\Models\Category;
use  App\Models\Cart;
use App\Models\product;



Route::get('/home', [ HomeController::class,'index'])->name('home');

Route::get('/',[FirstController::class,'mainpage']);
Route::get('/product/{id?}', [ProductController::class,'CatrgoryProduct'] );

Route::get('/addproduct', [ProductController::class,'addproduct']);

Route::post('/saveproduct' , [ProductController::class,'StoreProduct']);

Route::get('/review' , [FirstController::class,'review']);
Route::post('/savereview' ,[FirstController::class,'Storereview']);

Route::get('/removeproduct/{productid?}' , [ProductController::class,'Removeproduct']);
Route::get('/editeproduct/{productid?}' , [ProductController::class,'Editeproduct']);

Route::post('/search', function(Request $request){
  $product=  product::where('name','like','%'.$request->searchkey.'%')->paginate(3);
//   dd($product);
    return view('head.product',['product'=>$product]);
});
 Route::get('/cart',[CartController::class,'cart'] )->middleware('auth');
 Route::get('/productCart/{productid}',function( $productid){
  $newcart=new Cart();
  $newcart->product_id=$productid;
  $newcart->user_id=auth()->user()->id;
 $newcart->qunantity=1;
 $newcart->save();

 } )->middleware('auth');
 Auth::routes();
Route::get('test',function()
{
   return 'Hello ';
});
