<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelCrew extends Model
{
    protected $table = 'b0340_crew';

    protected $fillable = ['emergency_name', 'language_name', 'shift_name', 'hours_week', 'review_on', 'overtime_ok'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
