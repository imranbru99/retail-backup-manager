<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerParty extends Model
{
    protected $table = 'b0063_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'credit_ok', 'sequence_no'];

    protected $casts = ['last_visit_on' => 'date', 'credit_ok' => 'boolean'];
}
