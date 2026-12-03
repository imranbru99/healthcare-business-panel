<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelSupply extends Model
{
    protected $table = 'b0340_supply';

    protected $fillable = ['sku_code', 'contract_until', 'quality_ok', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
