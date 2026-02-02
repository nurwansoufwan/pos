<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   public static function getDataProduct(){
     $dataproduct =[
        [
            'code_product' => 'B01',
            'name_product' => 'Chocolatos',           
        ],

        [
            'code_product' => 'B02',
            'name_product' => 'Potato',
        ]
        ];

        return $dataproduct;
   }
}
