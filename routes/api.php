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
    Route::post('/check-driver-exists', [DriverController::class, 'checkDriverExists']);
    Route::post('/login-driver', [DriverController::class, 'loginDriver']);
    Route::post('/register-driver', [DriverController::class, 'registerDriver']);
});

Route::prefix('ride-requests')->group(function () {

    Route::get('/pending/{id}', [RideRequestController::class, 'pendingRequests']);
    Route::post('/', [RideRequestController::class, 'sendRequest']);
    Route::post('/{id}/reassign', [RideRequestController::class, 'reassignRequest']);
    Route::put('/{id}', [RideRequestController::class, 'update']);
    Route::get('/{id}', [RideRequestController::class, 'show']);
    Route::get('/accepted/{id}', [RideRequestController::class, 'showAccepted']);
    Route::put('/start/{id}', [RideRequestController::class, 'startRide']);
    Route::put('/end/{id}', [RideRequestController::class, 'endRide']);
    Route::put('/cancel/{id}', [RideRequestController::class, 'cancelRide']);
});

use App\Http\Controllers\SaveplaceController;

Route::post('/passengers/{passengerId}/saveplaces', [SaveplaceController::class, 'store']);
Route::put('/saveplaces/{saveplaceId}', [SaveplaceController::class, 'update']);
Route::delete('/saveplaces/{saveplaceId}', [SaveplaceController::class, 'destroy']);
Route::get('/passengers/{passengerId}/saveplaces', [SaveplaceController::class, 'index']);
