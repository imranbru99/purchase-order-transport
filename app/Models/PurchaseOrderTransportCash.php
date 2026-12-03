<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportCash extends Model
{
    protected $table = 'b0471_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'money_state', 'receipt_sent', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}
