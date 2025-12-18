<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class SuhuController extends Controller
{
    // halaman suhu
    public function index()
    {
        return view('suhu');
    }

    // API untuk fetch suhu
    public function data()
    {
        $token = session('iot_token');

        if (!$token) {
            return response()->json([
                'error' => 'Token tidak ditemukan di session'
            ], 401);
        }

        $response = Http::withToken($token)
            ->get('https://iot-api.belajarkoding.my.id/api/temperature/1');

        if ($response->failed()) {
            return response()->json([
                'error' => 'Request ke API gagal',
                'status' => $response->status(),
                'body' => $response->body(),
            ], 500);
        }

        // 🔥 KIRIM DATA APA ADANYA DARI API
        return response()->json($response->json());
    }
}
