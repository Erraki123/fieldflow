<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        auth()->user()->update([
            'current_lat'         => $request->lat,
            'current_lng'         => $request->lng,
            'location_updated_at' => now(),
            'en_ligne'            => true,
        ]);

        return response()->json(['ok' => true]);
    }
}
