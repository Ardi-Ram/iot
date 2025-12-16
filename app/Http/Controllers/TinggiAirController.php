<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TinggiAirController extends Controller
{
    /**
     * Menampilkan halaman monitoring tinggi air
     */
    public function index()
    {
        return view('Tinggi-air');
    }

    /**
     * API: Mengambil data tinggi air dan status pompa otomatis
     * Sesuai dengan struktur database:
     * - water_tank (min/max level, auto_mode)
     * - tank_realtime (water_level_cm, water_level_percent, distance_cm, flow_rate_lpm, dll)
     * - tank_alerts (alert_low_water, alert_high_water, dll)
     */
    public function data()
    {
        // ========== WATER TANK CONFIG ==========
        $minLevelPercent = 20; // Batas minimum untuk pompa ON
        $maxLevelPercent = 80; // Batas maksimum untuk pompa OFF
        $autoMode = true; // Mode otomatis aktif

        // ========== TANK REALTIME DATA (SIMULASI SENSOR) ==========
        $tankHeight = 150; // Tinggi tangki dalam cm

        // Inisialisasi level awal jika belum ada
        if (!Cache::has('water_level_cm')) {
            Cache::put('water_level_cm', rand(30, 100)); // Start dari tengah
        }

        $waterLevelCm = Cache::get('water_level_cm');
        $pumpStatus = Cache::get('pompa_status', 'off');

        // Simulasi konsumsi air (level turun) - lebih lambat
        $consumption = rand(5, 15) / 100; // 0.05 - 0.15 cm per cycle

        // Simulasi pompa (level naik) - lebih cepat
        $pumpRate = rand(20, 40) / 100; // 0.20 - 0.40 cm per cycle

        // Update level berdasarkan status pompa
        if ($pumpStatus === 'on') {
            // Pompa ON: air naik (pompa lebih kuat dari konsumsi)
            $waterLevelCm += $pumpRate - ($consumption * 0.3); // Konsumsi tetap jalan tapi lebih kecil
        } else {
            // Pompa OFF: air turun karena konsumsi
            $waterLevelCm -= $consumption;
        }

        // Batasi level air dalam range realistis (5-145 cm)
        $waterLevelCm = max(5, min(145, $waterLevelCm));

        // Simpan level baru
        Cache::put('water_level_cm', $waterLevelCm);

        // Hitung distance dari sensor ke permukaan air
        $distanceCm = $tankHeight - $waterLevelCm;

        // Hitung persentase level air
        $waterLevelPercent = ($waterLevelCm / $tankHeight) * 100;

        // Simulasi flow rate (0-5 L/m) - tergantung status pompa
        if ($pumpStatus === 'on') {
            $flowRateLpm = rand(25, 45) / 10; // 2.5 - 4.5 L/m saat pompa ON
        } else {
            $flowRateLpm = rand(0, 5) / 10; // 0 - 0.5 L/m saat pompa OFF (konsumsi kecil)
        }
        $isWaterFlowing = $flowRateLpm > 0.5;

        // Simulasi total volume
        $totalLitersToday = Cache::get('total_today', 0) + ($flowRateLpm / 60); // Tambah per detik
        if (date('H') == '00' && date('i') == '00') {
            $totalLitersToday = 0; // Reset tengah malam
        }
        Cache::put('total_today', $totalLitersToday);

        $totalLitersAlltime = Cache::get('total_alltime', 5430) + ($flowRateLpm / 60);
        Cache::put('total_alltime', $totalLitersAlltime);

        // ========== PUMP STATUS & AUTO LOGIC ==========
        $pumpStatus = Cache::get('pompa_status', 'off');

        // Logika pompa otomatis (sesuai dokumentasi)
        if ($autoMode) {
            if ($waterLevelPercent < $minLevelPercent && $pumpStatus !== 'on') {
                $pumpStatus = 'on';
                Cache::put('pompa_status', $pumpStatus);

                // Log pump action (untuk table pump_log)
                $this->logPumpAction('pump_on');
            } elseif ($waterLevelPercent > $maxLevelPercent && $pumpStatus !== 'off') {
                $pumpStatus = 'off';
                Cache::put('pompa_status', $pumpStatus);

                // Log pump action
                $this->logPumpAction('pump_off');
            }
        }

        // ========== TANK ALERTS ==========
        $alerts = [
            'alert_low_water' => $waterLevelPercent < $minLevelPercent,
            'alert_high_water' => $waterLevelPercent > $maxLevelPercent,
            'alert_pump_long_run' => $this->checkPumpLongRun($pumpStatus),
            'alert_no_flow' => ($pumpStatus === 'on' && !$isWaterFlowing),
            'pump_overheat_status' => $this->checkPumpOverheat($pumpStatus),
        ];

        // ========== RESPONSE JSON ==========
        return response()->json([
            // Water Tank Config
            'config' => [
                'min_level_percent' => $minLevelPercent,
                'max_level_percent' => $maxLevelPercent,
                'auto_mode' => $autoMode,
            ],

            // Tank Realtime
            'realtime' => [
                'water_level_cm' => round($waterLevelCm, 2),
                'distance_cm' => round($distanceCm, 2),
                'water_level_percent' => round($waterLevelPercent, 2),
                'flow_rate_lpm' => round($flowRateLpm, 2),
                'total_liters_today' => round($totalLitersToday, 2),
                'total_liters_alltime' => round($totalLitersAlltime, 2),
                'is_water_flowing' => $isWaterFlowing,
                'pump_status' => $pumpStatus === 'on' ? 1 : 0,
            ],

            // Tank Alerts
            'alerts' => $alerts,

            // Metadata
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'device_code' => 'TANK01',

            // Legacy support (untuk compatibility dengan frontend lama)
            'status_pompa' => $pumpStatus,
        ]);
    }

    /**
     * Log pump action (simulasi untuk table pump_log)
     */
    private function logPumpAction($action)
    {
        $logs = Cache::get('pump_logs', []);
        $logs[] = [
            'action' => $action,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ];

        // Simpan hanya 50 log terakhir
        if (count($logs) > 50) {
            array_shift($logs);
        }

        Cache::put('pump_logs', $logs);
    }

    /**
     * Check apakah pompa menyala terlalu lama (lebih dari 30 menit)
     */
    private function checkPumpLongRun($pumpStatus)
    {
        if ($pumpStatus !== 'on') {
            Cache::forget('pump_start_time');
            return false;
        }

        $startTime = Cache::get('pump_start_time');

        if (!$startTime) {
            Cache::put('pump_start_time', now());
            return false;
        }

        $duration = now()->diffInMinutes($startTime);
        return $duration > 30; // Alert jika lebih dari 30 menit
    }

    /**
     * Check apakah pompa overheating (simulasi berdasarkan durasi)
     */
    private function checkPumpOverheat($pumpStatus)
    {
        if ($pumpStatus !== 'on') {
            return false;
        }

        $startTime = Cache::get('pump_start_time');

        if (!$startTime) {
            return false;
        }

        $duration = now()->diffInMinutes($startTime);
        return $duration > 45; // Overheat jika lebih dari 45 menit
    }

    /**
     * API: Mengubah status pompa manual (override auto mode)
     */
    public function updatePompa(Request $request)
    {
        $status = $request->input('status');

        if (!in_array($status, ['on', 'off'])) {
            return response()->json(['error' => 'Status tidak valid'], 400);
        }

        Cache::put('pompa_status', $status);

        // Log pump action
        $this->logPumpAction('pump_' . $status);

        // Kirim command ke ESP8266 melalui MQTT (simulasi)
        $command = $status === 'on' ? 'CMD_PUMP_ON' : 'CMD_PUMP_OFF';

        return response()->json([
            'success' => true,
            'message' => 'Pompa ' . strtoupper($status),
            'status' => $status,
            'command_sent' => $command,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * API: Toggle auto mode
     */
    public function toggleAutoMode(Request $request)
    {
        $autoMode = $request->input('auto_mode', true);

        Cache::put('auto_mode', $autoMode);

        return response()->json([
            'success' => true,
            'message' => 'Mode otomatis ' . ($autoMode ? 'diaktifkan' : 'dinonaktifkan'),
            'auto_mode' => $autoMode,
            'command_sent' => 'CMD_AUTO_UPDATE',
        ]);
    }

    /**
     * API: Get pump logs
     */
    public function getPumpLogs()
    {
        $logs = Cache::get('pump_logs', []);

        return response()->json([
            'success' => true,
            'logs' => array_reverse($logs), // Terbaru di atas
            'total' => count($logs),
        ]);
    }
}
