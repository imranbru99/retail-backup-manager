<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailBackupManagerSupply extends Model
{
    protected $table = 'b0063_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
