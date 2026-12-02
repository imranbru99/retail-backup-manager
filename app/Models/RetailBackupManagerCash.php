<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerCash extends Model
{
    protected $table = 'b0063_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'method_name', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
