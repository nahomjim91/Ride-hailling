<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Passenger;
use App\Models\Driver;
use App\Models\RideRequest;
use Exception;
use Illuminate\Support\Facades\Log;
use Pusher\Pusher;

class RideRequestController extends Controller
{
    public function testRideRequest()
    {
        $tempRequestData = [
            'passenger_id' => "1",
            'driver_id' => 6,
            'request_data' => [
                'pickup_place' => [
                    'display_name' => 'Pickup Location',
                    'latitude' => '8.9886',
                    'longitude' => '38.7510',
                ],
                'destination_place' => [
                    'display_name' => 'Destination Location',
                    'latitude' => '8.9911',
                    'longitude' => '38.7537',
                ],
                'instructions' => 'Near the main road',
                'payment_method' => 'cash',
                'car_type' => 'economy',
                'stops_places' => [
                    [
                        'display_name' => 'Stop 1',
                        'latitude' => '8.9890',
                        'longitude' => '38.7520',
                    ],
                    [
                        'display_name' => 'Stop 2',
                        'latitude' => '8.9900',
                        'longitude' => '38.7530',
                    ],
                ],
            ],
        ];

        // Call the sendRequest method and pass the data as a request
        $request = new Request();
        $request->replace($tempRequestData);

        return $this->sendRequest($request);
    }
    public function sendRequest(Request $request)
    {
        $validated = $request->validate([
            'passenger_id' => 'required|string',
            'driver_id' => 'required|integer',
            'request_data' => 'required|array',
            'request_data.pickup_place' => 'required|array',
            'request_data.pickup_place.latitude' => 'required|numeric',
            'request_data.pickup_place.longitude' => 'required|numeric',
            'request_data.destination_place' => 'required|array',
            'request_data.destination_place.latitude' => 'required|numeric',
            'request_data.destination_place.longitude' => 'required|numeric',
            'request_data.instructions' => 'nullable|string',
            'request_data.payment_method' => 'required|string',
            'request_data.car_type' => 'required|string',
            'request_data.stops_places' => 'nullable|array',
            'request_data.stops_places.*.latitude' => 'required_with:request_data.stops_places|numeric',
            'request_data.stops_places.*.longitude' => 'required_with:request_data.stops_places|numeric',
        ]);


        // Save the ride request in the database
        $rideRequest = RideRequest::create([
            'passenger_id' => $validated['passenger_id'],
            'driver_id' => $validated['driver_id'],
            'pickup' => json_encode($validated['request_data']['pickup_place']),
            'destination' => json_encode($validated['request_data']['destination_place']),
            'instructions' => $validated['request_data']['instructions'] ?? '',
            'payment_method' => $validated['request_data']['payment_method'],
            'car_type' => $validated['request_data']['car_type'],
            'stops' => json_encode($validated['request_data']['stops_places'] ?? []),
            'status' => 'pending', // Default status
        ]);


        // Notify the first driver via Pusher

        return response()->json(['message' => 'Ride request sent!', 'rideRequest' => $rideRequest], 201);
    }

    // Reassign the ride request to the next driver
    public function reassignRequest(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
        ]);

        // Find the ride request
        $rideRequest = RideRequest::findOrFail($id);

        // Reassign to the next driver
        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => 'pending', // Reset status to pending
        ]);

        return response()->json($rideRequest);
    }

    // Update the ride request status (accepted/rejected)
    public function update(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
            'status' => 'required|in:accepted,rejected',
        ]);

        // Find the ride request
        $rideRequest = RideRequest::findOrFail($id);

        // Update the status
        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => $request->status,
        ]);

        return response()->json($rideRequest);
    }

    // Get the status of a ride request
    public function show($id)
    {
        $rideRequest = RideRequest::findOrFail($id);
        return response()->json($rideRequest);
    }
    // Get all pending ride requests (for drivers)
    public function pendingRequests($id)
    {
        Log::info('Pending requests');

        try {
            $requests = RideRequest::where('status', 'pending')
                ->where('driver_id', $id)
                ->get();
            return response()->json($requests);
        } catch (\Exception $e) {
            Log::error('Error fetching pending requests:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
    public function showAccepted($id)
    {
        try {
            // Fetch the latest accepted ride request for the given driver ID
            $request = RideRequest::where('status', 'accepted')
                ->where('driver_id', $id)
                ->latest() // Order by created_at in descending order
                ->first(); // Retrieve only the latest record

            // Check if a request was found
            if ($request) {
                return response()->json($request);
            } else {
                return response()->json(['message' => 'No accepted ride requests found'], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching accepted requests:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
    public function endRide(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
        ]);

        // Find the ride request
        $rideRequest = RideRequest::findOrFail($id);

        // Update the status to "ended"
        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => 'ended',
        ]);

        return response()->json($rideRequest);
    }
    public function startRide(Request $request, $id)
{
    // Validate the request
    $request->validate([
        'driver_id' => 'required|exists:drivers,driver_id',
    ]);

    // Find the ride request
    $rideRequest = RideRequest::findOrFail($id);

    // Check if the ride request is already started or completed
    if ($rideRequest->status === 'started') {
        return response()->json(['message' => 'Ride is already started.'], 400);
    }

    if ($rideRequest->status === 'ended') {
        return response()->json(['message' => 'Ride is already completed.'], 400);
    }

    // Update the status to "started"
    $rideRequest->update([
        'driver_id' => $request->driver_id,
        'status' => 'started',
    ]);

    return response()->json([
        'message' => 'Ride started successfully!',
        'rideRequest' => $rideRequest,
    ]);
}
}
