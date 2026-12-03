<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportParty extends Model
{
    protected $table = 'b0471_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'owner_name', 'tax_amount', 'balance_due'];

    protected $casts = ['credit_ok' => 'boolean', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
