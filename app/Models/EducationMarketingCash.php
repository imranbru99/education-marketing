<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingCash extends Model
{
    protected $table = 'b0391_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'due_on', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
