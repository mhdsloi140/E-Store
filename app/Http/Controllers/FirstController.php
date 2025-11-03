<?php

namespace App\Http\Controllers;
use  App\Models\Category;
use App\Models\product;
use Illuminate\Http\Request;
use App\Models\review;
class FirstController extends Controller
{
  public  function mainpage  () {
           $result=Category::all();
           $review=review::all();
    
            return view('head.welcome',['categories'=>$result,'review'=>$review] );
  }
  public function review()
  {
    $review=review::all();
    return view('customer.review' );
  }
  public function Storereview(Request $reqest){

            $reqest->validate([
                'name'=>'required',
                'email'=>'required|email',
                'phonenumber'=>'required',
                'job'=>'required',
                'message'=>'required'
            ]);

          $newreview=new review();
          $newreview->name=$reqest->name;
          $newreview->email=$reqest->email;
          $newreview->phonenumber=$reqest->phonenumber;
          $newreview->job=$reqest->job;
          $newreview->message=$reqest->message;

          $newreview->save();
          return redirect('/');

}

}
