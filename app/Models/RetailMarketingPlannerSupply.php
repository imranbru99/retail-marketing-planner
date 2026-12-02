<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerSupply extends Model
{
    protected $table = 'b0039_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'contact_name', 'min_order', 'currency_code'];

    protected $casts = [];
}
