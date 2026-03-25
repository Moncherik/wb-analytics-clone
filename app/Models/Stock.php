<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
        protected $fillable =
        [
                'nmid','barcode',
                'warehouseName','quantity',
                'price'
        ];
}
