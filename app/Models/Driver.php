<?php

namespace App\Models;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    /** @use HasFactory<\Database\Factories\DriverFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'license_number',
        'exp_sim',
        'experience_years',
    ];

    protected $casts = [
        'exp_sim' => 'date',
        'experience_years' => 'integer',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
