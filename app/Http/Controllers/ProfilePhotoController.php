<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilePhotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'passenger_id' => 'required|string'
        ]);

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'profile_' . $request->passenger_id . '_' . time() . '.' . $image->getClientOriginalExtension();
                
                // Store the image in the public disk under a profiles folder
                $path = $image->storeAs('public/profiles', $filename);
                
                // Get the URL for the stored image
                $url = Storage::url($path);
                
                // Update the passenger's profile photo in database
                // $passenger = Passenger::find($request->passenger_id);
                // $passenger->profile_photo = $url;
                // $passenger->save();

                return response()->json([
                    'success' => true,
                    'path' => $url
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'No image file uploaded'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}