<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CahayaController extends Controller
{
    private string $deviceId = 'lamp-B001'; // 🔥 FIX

    public function index()
    {
        return view('cahaya');
    }

    public function data()
    {
        $token = session('iot_token');
        if (!$token) {
            return response()->json(['message' => 'Token tidak ada'], 401);
        }

        $res = Http::withToken($token)
            ->get(config('services.iot.url') . "/api/lighting/{$this->deviceId}/status");

        if ($res->failed()) {
            return response()->json(['message' => 'Gagal ambil data'], 500);
        }

        return response()->json($res->json());
    }

    public function setMode(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:AUTO_LUX,AUTO_TIME,MANUAL'
        ]);

        $res = Http::withToken(session('iot_token'))
            ->post(config('services.iot.url') . "/api/lighting/{$this->deviceId}/mode", [
                'mode' => $request->mode
            ]);

        return response()->json($res->json(), $res->status());
    }

    public function manual(Request $request)
    {
        $request->validate([
            'command' => 'required|in:ON,OFF'
        ]);

        $res = Http::withToken(session('iot_token'))
            ->post(config('services.iot.url') . "/api/lighting/{$this->deviceId}/manual", [
                'command' => $request->command
            ]);

        return response()->json($res->json(), $res->status());
    }

    public function updateConfig(Request $request)
    {
        $res = Http::withToken(session('iot_token'))
            ->post(
                config('services.iot.url') . "/api/lighting/{$this->deviceId}/config",
                $request->all()
            );

        return response()->json($res->json(), $res->status());
    }
}
