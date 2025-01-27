<?php

namespace App\Http\Controllers;

use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PassengerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $passengers = Passenger::latest()->get()->map(function ($passenger) {
            return $passenger->only([
                'id',
                'first_name',
                'last_name',
                'profile_photo',
                'phone_number',
                'email',
                'created_at',
                'payment_method',
            ]);
        });

        return response()->json([
            'success' => true,
            'passengers' => $passengers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|string|unique:passengers,id',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'profile_photo' => 'required|string|max:255',
                'phone_number' => [
                    'nullable',
                    'string',
                    'min:10',
                    function ($attribute, $value, $fail) {
                        if ($value !== 'Unknown Number' && !preg_match('/^([0-9\s\-\+\(\)]*)$/', $value)) {
                            $fail('The phone number field format is invalid.');
                        }
                    },
                ],
                'email' => 'required|email|unique:passengers,email'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            $request['api_key'] = Passenger::generateApiKey();
            // $validated['api_key'] = Passenger::generateApiKey();
            $passenger = Passenger::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Passenger created successfully',
                
                'passenger' => $passenger->only([
                    'id',
                    'first_name',
                    'last_name',
                    'profile_photo',
                    'phone_number',
                    'email',
                    'created_at',
                    'payment_method',
                    'api_key'
                ])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $passenger = Passenger::find($id);

        if (!$passenger) {
            return response()->json([
                'success' => false,
                'message' => 'Passenger not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'passenger' => $passenger->only([
                'id',
                'first_name',
                'last_name',
                'profile_photo',
                'phone_number',
                'email',
                'payment_method',
                'created_at'
            ])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $passenger = Passenger::find($id);

        if (!$passenger) {
            return response()->json([
                'success' => false,
                'message' => 'Passenger not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'profile_photo' => 'sometimes|required|string|max:255',
            'phone_number' => 'sometimes|required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'email' => 'sometimes|required|email|unique:passengers,email,' . $id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $passenger->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Passenger updated successfully',
            'passenger' => $passenger->only([
                'id',
                'first_name',
                'last_name',
                'profile_photo',
                'phone_number',
                'email',
                'payment_method',
                'created_at'
            ])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $passenger = Passenger::find($id);

        if (!$passenger) {
            return response()->json([
                'success' => false,
                'message' => 'Passenger not found'
            ], 404);
        }

        // Delete profile photo if exists
        if ($passenger->profile_photo) {
            Storage::delete('public/profiles/' . $passenger->profile_photo);
        }

        $passenger->delete();

        return response()->json([
            'success' => true,
            'message' => 'Passenger deleted successfully'
        ]);
    }

    public function updatePaymentMethod(string $id , Request $request){

    }
}
