<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = 
    [
        'g_number', 
        'date', 
        'last_change_date'
        , 'supplier_article', '
        tech_size', 'barcode', 
        'total_price', '
        discount_percent', 
        'warehouse_name', 'oblast', 'nm_id','brand'
        ];
}
