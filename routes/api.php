<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\RideRequestController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/user', function () {
    return "hello";
});

Route::post('upload-profile-photo', [ProfilePhotoController::class, 'store']);

Route::post('/passenger', [PassengerController::class, 'store']);
Route::prefix('passenger')->group(function () {
    Route::get('/', [PassengerController::class, 'index']);
    Route::get('/{id}', [PassengerController::class, 'show']);
    Route::put('/{id}', [PassengerController::class, 'update']);
    Route::delete('/{id}', [PassengerController::class, 'destroy']);
});



Route::prefix('driver')->group(function () {
    Route::get('/passenger/{id}', [PassengerController::class, 'show']);
    Route::post('/get_driver', [DriverController::class, 'findNearbyDrivers']);
    Route::get('/get_driver/{id}', [DriverController::class, 'findDriverById']);
    Route::get('/get_driver_coordinates/{id}', [DriverController::class, 'driverCoordinates']);
});

// Route::prefix('ride-requests')->group(function () {
//     Route::post('/', [RideRequestController::class, 'store']);
//     Route::post('/ride-requests/{rideRequest}/accept', [RideRequestController::class, 'accept']);
// });


// Route::post('/ride-request', function (Request $request) {
//     return $request->all();
// });
Route::get('/ride-requests/pending/{id}', [RideRequestController::class, 'pendingRequests']);
Route::post('/ride-requests', [RideRequestController::class, 'sendRequest']);
Route::post('/ride-requests/{id}/reassign', [RideRequestController::class, 'reassignRequest']);
Route::put('/ride-requests/{id}', [RideRequestController::class, 'update']);
Route::get('/ride-requests/{id}', [RideRequestController::class, 'show']);
Route::get('/ride-requests/accepted/{id}', [RideRequestController::class, 'showAccepted']);
Route::put('/ride-requests/start/{id}', [RideRequestController::class, 'startRide']);
Route::put('/ride-requests/end/{id}', [RideRequestController::class, 'endRide']);

use App\Http\Controllers\SaveplaceController;

Route::post('/passengers/{passengerId}/saveplaces', [SaveplaceController::class, 'store']);
Route::put('/saveplaces/{saveplaceId}', [SaveplaceController::class, 'update']);
Route::delete('/saveplaces/{saveplaceId}', [SaveplaceController::class, 'destroy']);
Route::get('/passengers/{passengerId}/saveplaces', [SaveplaceController::class, 'index']);