<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TerminalController extends Controller
{
    public function index($code)
    {
        return view('terminal', [
            'terminalCode' => $code
        ]);
    }

    /**
     * Ambil status terminal (relay state)
     * Catatan: jika API belum ada GET status,
     * ini bisa disesuaikan / mock dari backend
     */
    public function status($code)
    {
        $token = session('iot_token');

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token tidak tersedia'
            ], 401);
        }

        // ⬇️ Jika nanti ada GET status terminal, ganti di sini
        // sementara kita return dummy agar UI hidup
        return response()->json([
            'status' => true,
            'data' => [
                'is_on1' => 0,
                'is_on2' => 0,
                'updated_at' => now()->toTimeString()
            ]
        ]);
    }

    /**
     * Kontrol relay terminal
     */
    public function control(Request $request, $code)
    {
        $token = session('iot_token');

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token tidak tersedia'
            ], 401);
        }

        $res = Http::withToken($token)
            ->post(config('services.iot.url') . "/api/terminal/{$code}", [
                'is_on1' => $request->is_on1,
                'is_on2' => $request->is_on2,
            ]);

        if ($res->failed()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengontrol terminal'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Terminal berhasil dikontrol'
        ]);
    }
}
