<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Truck;
use App\Models\Driver;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Masa peringatan (hari)
        $warningDays = 30;
        $thresholdDate = $today->copy()->addDays($warningDays);

        // 1. Total Trip Hari Ini
        $totalTripToday = Trip::whereDate('trip_date', $today)->count();

        // 2. Penghitungan Masa Aktif
        $expiringKirCount = Truck::where('exp_kir', '<=', $thresholdDate)->count();
        $expiringSimCount = Driver::where('exp_sim', '<=', $thresholdDate)->count();

        // 3. Data Truck 
        $truckStatus = [
            'available'   => Truck::where('status', 'available')->count(),
            'on_trip'     => Truck::where('status', 'on_trip')->count(),
            'maintenance' => Truck::where('status', 'maintenance')->count(),
        ];

        return view('dashboard', compact(
            'totalTripToday',
            'expiringKirCount',
            'expiringSimCount',
            'truckStatus',
        ));
    }
}
