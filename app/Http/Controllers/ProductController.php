<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function index(){
        $tittle = "Product";
        $dataproduct = Product::getDataProduct();
        return view('product.index', compact('tittle', 'dataproduct'));
    }

    public function store(){
        echo "This Page Product Index";
    }
    public function update(){
        echo "This Page Product Index";
    }
    public function destroy (){
        echo "This Page Product Index";
    }


}
