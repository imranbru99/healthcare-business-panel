<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelParty extends Model
{
    protected $table = 'b0340_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'consent_on_file', 'phone_no', 'window_start'];

    protected $casts = ['consent_on_file' => 'boolean', 'window_start' => 'datetime'];
}
