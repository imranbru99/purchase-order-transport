<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportDiary extends Model
{
    protected $table = 'b0471_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'witness_name', 'attachment_ref', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
