<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerDiary extends Model
{
    protected $table = 'b0063_diary';

    protected $fillable = ['entry_title', 'happened_at', 'attachment_ref', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
