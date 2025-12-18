<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class TinggiAirController extends Controller
{
    // halaman tinggi air
    public function index()
    {
        return view('tinggi-air');
    }

    // ambil data tinggi air
    public function data()
    {
        try {
            $token = session('iot_token');

            if (!$token) {
                return response()->json([
                    'status' => false,
                    'message' => 'Token tidak ada'
                ], 401);
            }

            $url = config('services.iot.url');

            if (!$url) {
                return response()->json([
                    'status' => false,
                    'message' => 'IOT_API_URL belum diset'
                ], 500);
            }

            // ⚠️ SESUAI API KAMU
            $res = Http::withToken($token)
                ->get($url . '/api/water-level/1');

            if ($res->failed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal ambil data tinggi air',
                    'http_status' => $res->status(),
                    'body' => $res->body()
                ], 500);
            }

            return response()->json($res->json());
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
