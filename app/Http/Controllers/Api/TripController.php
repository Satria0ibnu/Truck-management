<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Service\TripService;
use App\Http\Resources\TripResource;
use Illuminate\Http\Request;

class TripController extends Controller
{
    protected TripService $tripService;

    public function __construct(TripService $tripService)
    {
        $this->tripService = $tripService;
    }

    /**
     * GET api/trips
     */
    public function index(Request $request)
    {
        $trips = $this->tripService->getAllTrips($request->input('per_page', 15));

        return TripResource::collection($trips);
    }

    /**
     * POST api/trips
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'truck_id'       => 'required|exists:trucks,id',
            'driver_id'      => 'required|exists:drivers,id',
            'start_location' => 'required|string|max:255',
            'end_location'   => 'required|string|max:255',
            'distance'       => 'required|integer|min:0',
            'trip_date'      => 'required|date',
        ]);

        try {
            $trip = $this->tripService->createTrip($validated);
            return new TripResource($trip);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * GET api/trips/{id}
     */
    public function show(int $id)
    {
        try {
            $trip = $this->tripService->getTripById($id);
            return new TripResource($trip);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Trip tidak ditemukan'], 404);
        }
    }
}
