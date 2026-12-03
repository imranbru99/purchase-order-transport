<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportRecord extends Model
{
    protected $table = 'b0471_record';

    protected $fillable = ['po_number', 'vendor_name', 'line_count', 'lane_name', 'due_on', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
