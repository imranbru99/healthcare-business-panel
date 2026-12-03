<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelRecord extends Model
{
    protected $table = 'b0340_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'location_name', 'handler_name', 'sequence_no'];

    protected $casts = ['fee_amount' => 'decimal:2'];
}
