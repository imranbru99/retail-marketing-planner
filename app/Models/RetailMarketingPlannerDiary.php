<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailMarketingPlannerDiary extends Model
{
    protected $table = 'b0039_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'closed_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
