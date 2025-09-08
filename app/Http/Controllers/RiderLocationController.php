<?php

namespace App\Http\Controllers;

use App\Events\RiderLocationUpdated;
use App\Models\Rider;
use Illuminate\Http\Request;

class RiderLocationController extends Controller
{
    public function updateLocation(Request $request, Rider $rider)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $rider->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Broadcast the location update
        event(new RiderLocationUpdated($rider));

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'rider' => [
                'id' => $rider->id,
                'name' => $rider->name,
                'latitude' => $rider->latitude,
                'longitude' => $rider->longitude,
            ]
        ]);
    }

    public function getLocation(Rider $rider)
    {
        return response()->json([
            'rider_id' => $rider->id,
            'name' => $rider->name,
            'latitude' => $rider->latitude,
            'longitude' => $rider->longitude,
            'updated_at' => $rider->updated_at,
        ]);
    }
}
