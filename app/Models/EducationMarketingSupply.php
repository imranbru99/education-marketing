<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationMarketingSupply extends Model
{
    protected $table = 'b0391_supply';

    protected $fillable = ['warehouse_name', 'currency_code', 'last_cost', 'lead_days', 'next_delivery', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
