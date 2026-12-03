<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportSupply extends Model
{
    protected $table = 'b0471_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
