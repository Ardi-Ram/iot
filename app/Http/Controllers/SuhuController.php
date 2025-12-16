<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SuhuController extends Controller
{
    /**
     * Menampilkan halaman monitoring suhu
     */
    public function index()
    {
        return view('suhu');
    }

    /**
     * API: Mengambil data suhu dan kelembapan (DATA DUMMY)
     */
    public function data()
    {
        // ========== INISIALISASI DATA AWAL ==========
        if (!Cache::has('room_temperature_c')) {
            Cache::put('room_temperature_c', rand(24, 28)); // Start nyaman
        }

        if (!Cache::has('room_humidity_percent')) {
            Cache::put('room_humidity_percent', rand(45, 60)); // Start nyaman
        }

        // ========== AMBIL DATA DARI CACHE ==========
        $temperature = Cache::get('room_temperature_c');
        $humidity = Cache::get('room_humidity_percent');

        // ========== SIMULASI PERUBAHAN DATA ==========
        // Suhu naik/turun perlahan
        $tempChange = rand(-3, 8) / 10; // -0.3 sampai +0.8 derajat
        $temperature += $tempChange;
        $temperature = max(18, min(38, $temperature)); // Batasi 18-38°C

        // Kelembapan naik/turun perlahan
        $humidityChange = rand(-8, 8) / 10; // -0.8 sampai +0.8 persen
        $humidity += $humidityChange;
        $humidity = max(20, min(90, $humidity)); // Batasi 20-90%

        // Simpan data baru
        Cache::put('room_temperature_c', $temperature);
        Cache::put('room_humidity_percent', $humidity);

        // ========== LOGIKA COMFORT STATUS ==========
        // Comfortable: 22-28°C dan 40-65% RH
        // Hot: Suhu > 30°C
        // Humid: Kelembapan > 70%
        // Dry: Kelembapan < 30%

        $comfortStatus = 'comfortable';

        if ($temperature > 30) {
            $comfortStatus = 'hot';
        } elseif ($humidity > 70) {
            $comfortStatus = 'humid';
        } elseif ($humidity < 30) {
            $comfortStatus = 'dry';
        } elseif ($temperature >= 22 && $temperature <= 28 && $humidity >= 40 && $humidity <= 65) {
            $comfortStatus = 'comfortable';
        }

        // ========== LOGIKA ALERTS ==========
        $alertHighTemp = $temperature > 32;
        $alertHighHumidity = $humidity > 80;
        $alertLowHumidity = $humidity < 25;

        // Room status (alert jika ada yang aktif)
        $roomStatus = ($alertHighTemp || $alertHighHumidity || $alertLowHumidity) ? 'alert' : 'normal';

        // ========== RESPONSE JSON ==========
        return response()->json([
            'unit_id' => 1,
            'room_status' => $roomStatus,

            'realtime' => [
                'room_temperature_c' => round($temperature, 1),
                'room_humidity_percent' => round($humidity, 1),
                'comfort_status' => $comfortStatus,
            ],

            'alerts' => [
                'high_temp' => $alertHighTemp,
                'high_humidity' => $alertHighHumidity,
                'low_humidity' => $alertLowHumidity,
            ],

            'timestamp' => now()->format('Y-m-d H:i:s'),

            // Legacy support untuk compatibility
            'suhu' => round($temperature, 1),
            'kelembapan' => round($humidity, 1),
        ]);
    }
}
