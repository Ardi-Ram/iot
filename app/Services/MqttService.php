<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttService
{
    protected $mqtt;

    public function __construct()
    {
        $server = '10.161.252.74';
        $port = 1883;

        $settings = (new ConnectionSettings)
            ->setUsername('user1')
            ->setPassword('12345678');

        $this->mqtt = new MqttClient($server, $port, 'laravel_server');
        $this->mqtt->connect($settings, true);
    }

    public function publish($topic, $message)
    {
        $this->mqtt->publish($topic, $message, 0, false);
        $this->mqtt->disconnect();
    }
}
