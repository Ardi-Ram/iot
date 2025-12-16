<?php

namespace App\Console\Commands;

use App\Models\Lightning\LightingSetting;
use App\Models\Lightning\LightingUnit;
use Illuminate\Console\Command;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class MqttLightingListener extends Command
{
    protected $signature = 'mqtt:lighting-listen';
    protected $description = 'Listen lighting MQTT topics';
    protected $mqtt;

    public function handle()
    {
        $server   = '10.161.252.74';
        $port     = 1883;
        $clientId = 'laravel-listener-lighting';
        $username = 'user1';
        $password = '12345678';

        $mqtt = new MqttClient($server, $port, $clientId);

        $settings = (new ConnectionSettings)
            ->setUsername($username)
            ->setPassword($password)
            ->setKeepAliveInterval(60)
            ->setUseTls(false);

        $mqtt->connect($settings, true);
        echo "MQTT Connected!\n";



        $mqtt->subscribe('lighting/+/sensor', function (string $topic, string $message) {

            $unit = explode('/', $topic)[1];
            $data = json_decode($message, true);

            if (!$data) return;

            LightingUnit::updateOrCreate(
                ['id' => $unit],
                [
                    'current_lux'  => $data['lux'],
                    'lamp_status'  => $data['lamp_status'],
                    'updated_at'   => now()
                ]
            );
        });

        $mqtt->loop(true);
    }

    private function handleSensorMessage($topic, $message)
    {
        $unitId = explode('/', $topic)[1];
        $data   = json_decode($message, true);

        if (!$data) return;

        // Update realtime data sensor
        $unit = LightingUnit::updateOrCreate(
            ['id' => $unitId],
            [
                'current_lux' => $data['lux'],
                'lamp_status' => $data['lamp_status'],
                'updated_at'  => now(),
            ]
        );

        // Ambil setting
        $settings = LightingSetting::where('unit_id', $unitId)->first();
        if (!$settings) return;

        $mode = $unit->mode;

        // -----------------------
        // MODE AUTO_LUX
        // -----------------------
        if ($mode === 'AUTO_LUX') {

            $lux = $data['lux'];

            if ($lux < $settings->lux_threshold) {
                // ON
                $this->mqtt->publish("lighting/$unitId/command", "ON");
                $unit->lamp_status = "ON";
                $unit->save();

                echo "AUTO_LUX → Lampu $unitId NYALA (lux $lux < threshold {$settings->lux_threshold})\n";
            }

            if ($lux > $settings->lux_threshold + 10) {
                // OFF
                $this->mqtt->publish("lighting/$unitId/command", "OFF");
                $unit->lamp_status = "OFF";
                $unit->save();

                echo "AUTO_LUX → Lampu $unitId MATI (lux $lux > threshold + hysteresis)\n";
            }
        }

        // -----------------------
        // MODE AUTO_TIME
        // -----------------------
        if ($mode === 'AUTO_TIME') {
            $now = now();

            // Convert active_days string ke array
            $activeDays = explode(',', $settings->active_days);

            $dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            $currentDayName = $dayNames[$now->dayOfWeekIso - 1];

            $activeDays = explode(',', $settings->active_days);
            if (!in_array($currentDayName, $activeDays)) return;

            $onTime  = \Carbon\Carbon::createFromFormat('H:i', $settings->on_time);
            $offTime = \Carbon\Carbon::createFromFormat('H:i', $settings->off_time);

            if ($now->between($onTime, $offTime)) {
                $this->mqtt->publish("lighting/$unitId/command", "ON");
                $unit->lamp_status = "ON";
                $unit->schedule_active = 1;
            } else {
                $this->mqtt->publish("lighting/$unitId/command", "OFF");
                $unit->lamp_status = "OFF";
                $unit->schedule_active = 0;
            }

            $unit->save();
        }
    }
}
