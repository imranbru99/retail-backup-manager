<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerRecord extends Model
{
    protected $table = 'b0063_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'priority_band', 'sequence_no'];

    protected $casts = [];
}
