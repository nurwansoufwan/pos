<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelangganController extends Controller
{
    //
    public function index(){
        $data ['tittle'] = "Page Pelanggan ";
        $data ['nameproduct'] = "Chocolatos";
        return view('pelanggan.index',$data);
    }
}
