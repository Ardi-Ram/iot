<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WaterTankController extends Controller
{
    private int $tankId = 1; // DEFAULT TANK

    public function index()
    {
        return view('tinggi-air', [
            'tankId' => $this->tankId
        ]);
    }

    public function data()
    {
        $token = session('iot_token');

        $res = Http::withToken($token)
            ->get(config('services.iot.url') . "/api/tanks/{$this->tankId}");

        return response()->json($res->json());
    }

    public function setMode(Request $request)
    {
        $token = session('iot_token');

        return Http::withToken($token)
            ->post(config('services.iot.url') . "/api/tanks/{$this->tankId}", [
                'auto_mode' => $request->auto_mode
            ])
            ->json();
    }

    public function updateConfig(Request $request)
    {
        $token = session('iot_token');

        return Http::withToken($token)
            ->post(config('services.iot.url') . "/tanks/{$this->tankId}/config", [
                'water_min_level' => $request->min_level,
                'water_max_level' => $request->max_level,
                'tank_height_cm'  => $request->tank_height,
            ])
            ->json();
    }
}
