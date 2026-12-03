<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingParty extends Model
{
    protected $table = 'b0391_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'source_name', 'sequence_no'];

    protected $casts = ['active_student' => 'boolean'];
}
