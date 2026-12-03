<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingRecord extends Model
{
    protected $table = 'b0391_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'reference_code', 'window_end', 'tax_amount'];

    protected $casts = ['session_on' => 'date', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
