<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use  App\Models\Category;
class DatabaseSeeder extends Seeder
{

    public function run(): void
    {


        $category= [ ['id'=>1,'name'=>'نباتات الزينة الداخلية ','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                      'imagepath'=>'1_dw5i0JGPrWu0lvxEY8Jm_w.jpg'],
                    ['id'=>2,'name'=>' نباتات الزينة الخارجية','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                     'imagepath'=>'جوهرة الاوركيد.webp'],
                     ['id'=>3,'name'=>'  الزهور ','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                     'imagepath'=>'best-product-5.jpg'],
                     ['id'=>4,'name'=>' الزهور المنزلية  ','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                     'imagepath'=>'best-product-2.jpg',]
                    ];

        DB::table('categories')->insert($category);
        $product= [ ['id'=>1,'name'=>'نبات الصداقة','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                       'imagepath'=>'زهرة العالم الاخضر.webp','quantity'=>10,
                       'Pricre'=>3.4,
                       'category_id'=>1],
                    ['id'=>2,'name'=>'جوهرة الأوركيد','description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod te incididunt',
                       'imagepath'=>'جوهرة الاوركيد.webp','quantity'=>10,
                       'Pricre'=>3.4,
                       'category_id'=>2
                    ]];
        DB::table('products')->insert($product);





    }
    }

