<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\Cart;
class CartController extends Controller
{
   public function cart()
   {
    $user_id=auth()->user()->id;
    $cartProducts=Cart::where('user_id',$user_id)->get();
    return view('head.cart',['cartProduct'=>$cartProducts]);
   }
}
