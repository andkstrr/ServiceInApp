<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'owner_name',
        'plate_number',
        'vehicle_category_id',
        'complaint',
        'service_status',
        'mechanic_note',
        'service_code',
        'vehicle_photo'
    ];

    public function category()
    {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }
}
