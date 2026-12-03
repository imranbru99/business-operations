<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOperationsSupply extends Model
{
    protected $table = 'b0923_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'next_delivery', 'min_order', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
