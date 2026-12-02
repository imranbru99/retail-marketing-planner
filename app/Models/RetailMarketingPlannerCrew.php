<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerCrew extends Model
{
    protected $table = 'b0039_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'phone_no', 'skill_name', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
