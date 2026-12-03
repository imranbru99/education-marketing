<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingCrew extends Model
{
    protected $table = 'b0391_crew';

    protected $fillable = ['badge_code', 'crew_note', 'emergency_name', 'hourly_rate', 'active_crew', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
