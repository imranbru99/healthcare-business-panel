<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareBusinessPanelDiary extends Model
{
    protected $table = 'b0340_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'entry_body', 'severity', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}
