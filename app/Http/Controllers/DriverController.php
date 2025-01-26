<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverCoordinate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function findNearbyDrivers(Request $request)
    {
        // Validate input coordinates
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = 500; // Radius in meters

        // Use Haversine formula to calculate distances
        $drivers = DriverCoordinate::select(
            'driver_id',
            'latitude',
            'longitude',
            DB::raw("
                (6371000 * ACOS(
                    COS(RADIANS(?)) * COS(RADIANS(latitude)) * 
                    COS(RADIANS(longitude) - RADIANS(?)) +
                    SIN(RADIANS(?)) * SIN(RADIANS(latitude))
                )) AS distance
            ")
        )
            ->addBinding([$latitude, $longitude, $latitude]) // Bind parameters
            ->having('distance', '<=', $radius)
            ->orderBy('distance', 'asc')
            ->get();

        // Load related driver details
        $drivers->load('driver');

        // Format the response
        $formattedDrivers = $drivers->map(function ($driver) {
            return [
                'driver_id' => $driver->driver_id,
                'first_name' => $driver->driver->first_name,
                'last_name' => $driver->driver->last_name,
                'phone_number' => $driver->driver->phone_number,
                'profile_photo' => $driver->driver->profile_photo,
                'vehicle_make' => $driver->driver->vehicle_make,
                'vehicle_category' => $driver->driver->vehicle_category,
                'vehicle_model' => $driver->driver->vehicle_model,
                'vehicle_color' => $driver->driver->vehicle_color,
                'license_plate' => $driver->driver->license_plate,
                'location' => [
                    'latitude' => $driver->latitude,
                    'longitude' => $driver->longitude,
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Nearby drivers retrieved successfully',
            'drivers' => $formattedDrivers,
        ]);
    }

    public function findDriverById(int $id)
    {
        $driverId = $id;
        try {
            $driver = Driver::find($driverId);

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found',
                ], 404);
            }

            // Select only the required fields
            $filteredDriver = [
                'driver_id' => $driver->driver_id,
                'phone_number' => $driver->phone_number,
                'first_name' => $driver->first_name,
                'last_name' => $driver->last_name,
                'profile_photo' => $driver->profile_photo,
                'vehicle_make' => $driver->vehicle_make,
                'vehicle_model' => $driver->vehicle_model,
                'vehicle_category' => $driver->vehicle_category,
                'vehicle_color' => $driver->vehicle_color,
                'license_plate' => $driver->license_plate,
                'location' => [
                    'latitude' => $driver->coordinate->latitude,
                    'longitude' => $driver->coordinate->longitude
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'Driver retrieved successfully',
                'driver' => $filteredDriver,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching driver',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function driverCoordinates(int $id)
    {
        $driverId = $id;
        try {
            $driver = Driver::find($driverId);

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Driver coordinates retrieved successfully',
                'coordinates' => [
                    'displayName' => $driver->first_name . ' ' . $driver->last_name,
                    'latitude' => $driver->coordinate->latitude,
                    'longitude' => $driver->coordinate->longitude
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching driver coordinates',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
