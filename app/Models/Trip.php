<?php

namespace App\Models;

use App\Models\Driver;
use App\Models\Truck;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    /** @use HasFactory<\Database\Factories\TripFactory> */
    use HasFactory;

    protected $fillable = [
        'truck_id',
        'driver_id',
        'start_location',
        'end_location',
        'distance',
        'trip_date',
    ];

    protected $casts = [
        'trip_date' => 'date',
        'distance' => 'integer',
        'truck_id' => 'integer',
        'driver_id' => 'integer',
    ];

    public function truck()
    {
        return $this->belongsTo(Truck::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
