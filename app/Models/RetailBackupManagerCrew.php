<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerCrew extends Model
{
    protected $table = 'b0063_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'active_crew', 'crew_note', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
