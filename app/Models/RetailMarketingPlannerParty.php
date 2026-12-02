<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerParty extends Model
{
    protected $table = 'b0039_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'reference_code', 'quantity_count'];

    protected $casts = [];
}
