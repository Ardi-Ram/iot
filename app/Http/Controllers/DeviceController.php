<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DeviceController extends Controller
{
    public function index()
    {
        $token = session('iot_token');

        if (!$token) {
            return redirect('/login');
        }

        $response = Http::withToken($token)
            ->get(config('services.iot.url') . '/api/devices');



        $devices = $response->json('data');

        return view('devices', compact('devices'));
    }
}
