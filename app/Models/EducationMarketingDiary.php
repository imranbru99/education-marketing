<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingDiary extends Model
{
    protected $table = 'b0391_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'attachment_ref', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
