<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelCash extends Model
{
    protected $table = 'b0340_cash';

    protected $fillable = ['currency_code', 'late_fee', 'issued_on', 'tax_amount', 'chase_on', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
