<?php

namespace App\Models;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    /** @use HasFactory<\Database\Factories\TruckFactory> */
    use HasFactory;

    protected $fillable = [
        'license_plate',
        'model',
        'capacity',
        'exp_kir',
        'status',
    ];

    protected $casts = [
        'exp_kir' => 'date',
        'capacity' => 'integer',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
