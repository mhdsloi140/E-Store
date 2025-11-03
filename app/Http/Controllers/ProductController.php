<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\Category;
use  App\Models\product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function addproduct()
    {
       $allcategory= Category::all();

        return view('products.addproduct',['allcategory'=>$allcategory]);
    }
    public function StoreProduct(Request $reqest){
        $reqest->validate([
            'name'=>'required',
            'description'=>'required',
            'imagepath'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quantity'=>'required',
            'Pricre'=>''
        ]);
if($reqest->id)
  {
    //تعديل منتج
    $currentproduct=product::find($reqest->id);
    $currentproduct->name=$reqest->name;
    $currentproduct->description=$reqest->description;
    $currentproduct->imagepath=$reqest->imagepath;
    $currentproduct->quantity=$reqest->quantity;
    $currentproduct->Pricre=$reqest->Pricre;
    $currentproduct->category_id=$reqest->category_id;
    $currentproduct->save();
    return redirect('/product');

  }
else
   {
//اضفة منتج
      $newproduct=new product();
      $newproduct->name=$reqest->name;
      $newproduct->description=$reqest->description;
      $newproduct->quantity=$reqest->quantity;
      $newproduct->Pricre=$reqest->Pricre;
      $newproduct->category_id=$reqest->category_id;
      if ($reqest->has('imagepath')) {
        $path=$reqest->imagepath ->move('uploads',Str::uuid()->toString().'-'.$reqest->file('imagepath')->getClientOriginalName()) ;
      }

      $newproduct->imagepath=$path;
      $newproduct->save();
      return redirect('/addproduct');
    }
    }

public function Editeproduct($productid=null)
    {
        if($productid)
        {
         $editeproduct=product::findorfail($productid);
         $category=Category::all();

         return view('products.edite',['product'=>$editeproduct,'allcategory'=>$category]);
        }
        else
        {
            abort(403,'Plaes Enter Product ID in The Route');
        }
    }
public  function CatrgoryProduct($cat_id=null)
    {
        if($cat_id)
        {
         $products=DB::table('products')->where('category_id',$cat_id)->paginate(3);

           return view('head.product',['product'=>$products]);
        }
       else
       {
        $products=product::paginate(3);

        return view('head.product',['product'=>$products]);
       }


    }
public  function Removeproduct($productid=null)
{

    if($productid)
    {
        $removeproduct=product::find($productid);
        $removeproduct->delete();
        return redirect('/product');
    }
   else
   {
    abort(403,'Plaes Enter Product ID in The Route');
   }


}

}
