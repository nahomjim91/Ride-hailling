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


        $rideRequest = RideRequest::create([
            'passenger_id' => $validated['passenger_id'],
            'driver_id' => $validated['driver_id'],
            'pickup' => json_encode($validated['request_data']['pickup_place']),
            'destination' => json_encode($validated['request_data']['destination_place']),
            'instructions' => $validated['request_data']['instructions'] ?? '',
            'payment_method' => $validated['request_data']['payment_method'],
            'car_type' => $validated['request_data']['car_type'],
            'stops' => json_encode($validated['request_data']['stops_places'] ?? []),
            'status' => 'pending',
        ]);


        return response()->json(['message' => 'Ride request sent!', 'rideRequest' => $rideRequest], 201);
    }


    public function reassignRequest(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
        ]);

        $rideRequest = RideRequest::findOrFail($id);

        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => 'pending',
        ]);

        return response()->json($rideRequest);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
            'status' => 'required|in:accepted,rejected',
        ]);

        $rideRequest = RideRequest::findOrFail($id);

        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => $request->status,
        ]);

        return response()->json($rideRequest);
    }

    public function show($id)
    {
        $rideRequest = RideRequest::findOrFail($id);
        return response()->json($rideRequest);
    }
    public function pendingRequests($id)
    {
        Log::info('Pending requests');

        try {
            $requests = RideRequest::where('status', 'pending')
                ->where('driver_id', $id)
                ->get();
            if (count($requests) > 0) {
                return response()->json($requests[0]);
            }
            return response()->json([], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching pending requests:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
    public function showAccepted($id)
    {
        try {

            $request = RideRequest::where('status', 'accepted')
                ->where('driver_id', $id)
                ->latest()
                ->first();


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


        $rideRequest = RideRequest::findOrFail($id);


        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => 'ended',
        ]);

        return response()->json($rideRequest);
    }
    public function cancelRide(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
        ]);


        $rideRequest = RideRequest::findOrFail($id);


        $rideRequest->update([
            'driver_id' => $request->driver_id,
            'status' => 'canceled',
        ]);

        return response()->json($rideRequest);
    }
    public function startRide(Request $request, $id)
    {

        $request->validate([
            'driver_id' => 'required|exists:drivers,driver_id',
        ]);


        $rideRequest = RideRequest::findOrFail($id);


        if ($rideRequest->status === 'started') {
            return response()->json(['message' => 'Ride is already started.'], 400);
        }

        if ($rideRequest->status === 'ended') {
            return response()->json(['message' => 'Ride is already completed.'], 400);
        }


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
