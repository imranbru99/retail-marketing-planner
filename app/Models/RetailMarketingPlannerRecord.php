<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerRecord extends Model
{
    protected $table = 'b0039_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'priority_band', 'window_end'];

    protected $casts = ['sold_on' => 'date', 'window_end' => 'datetime'];
}
