<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Customer extends Model
{
    public static function getAll(){
       $customer = DB::table('customers')->get();
       return $customer;
    }
}
