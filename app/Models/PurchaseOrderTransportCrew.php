<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderTransportCrew extends Model
{
    protected $table = 'b0471_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'hired_on', 'review_on', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
