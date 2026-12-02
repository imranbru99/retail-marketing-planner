<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerCash extends Model
{
    protected $table = 'b0039_cash';

    protected $fillable = ['money_title', 'payer_name', 'method_name', 'reference_code', 'late_fee', 'approved_flag'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
