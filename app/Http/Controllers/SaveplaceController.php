<?php

namespace App\Http\Controllers;

use App\Models\Passenger;
use App\Models\Saveplace;
use App\Models\SavePlacePassenger;
use Illuminate\Http\Request;

class SaveplaceController extends Controller
{
    /**
     * Save a new place for a passenger.
     */
    public function store(Request $request, $passengerId)
    {
        // Validate the request
        $request->validate([
            'placename' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Find the passenger
        $passenger = Passenger::findOrFail($passengerId);

        // Create a new Saveplace
        $saveplace = new SavePlacePassenger([
            'placename' => $request->placename,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Associate the Saveplace with the Passenger
        $passenger->saveplaces()->save($saveplace);

        return response()->json([
            'message' => 'Saveplace created successfully',
            'saveplace' => $saveplace,
        ], 201);
    }

    /**
     * Update a saved place.
     */
    public function update(Request $request, $saveplaceId)
    {
        // Validate the request
        $request->validate([
            'placename' => 'sometimes|string|max:255',
            'latitude' => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
        ]);

        // Find the Saveplace
     try {  $saveplace = SavePlacePassenger::findOrFail($saveplaceId);

        // Update the Saveplace
        $saveplace->update($request->only(['placename', 'latitude', 'longitude']));

        return response()->json([
            'message' => 'Saveplace updated successfully',
            'saveplace' =>  SavePlacePassenger::findOrFail($saveplaceId),
        ], 200);}
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Saveplace not found : '.$e->getMessage(),
            ], 404);
        }
    }

    /**
     * Delete a saved place.
     */
    public function destroy($saveplaceId)
    {
        // Find the Saveplace
        $saveplace = SavePlacePassenger::findOrFail($saveplaceId);

        // Delete the Saveplace
        $saveplace->delete();

        return response()->json([
            'message' => 'Saveplace deleted successfully',
        ], 200);
    }

    /**
     * Show all saved places for a passenger.
     */
    public function index($passengerId)
    {
        // Find the passenger
        $passenger = Passenger::findOrFail($passengerId);

        // Get all Saveplaces for the passenger
        $saveplaces = $passenger->saveplaces;

        return response()->json([
            'message' => 'Saveplaces retrieved successfully',
            'saveplaces' => $saveplaces,
        ], 200);
    }
}