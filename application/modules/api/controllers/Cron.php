<?php
defined('BASEPATH') OR exit('No direct script access allowed.');

require('vendor/autoload.php');

class Cron extends MX_Controller{
    
    public function __construct()
    {
        parent::__construct();
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        $this->load->model('auth/Crud_model');
    }
    
    public function index()
    {
        $server   = '134.209.148.252';
        $port     = 1883;
        $clientId = 'php_mqtt_client';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $connectionSettings = (new \PhpMqtt\Client\ConnectionSettings)
            ->setUsername('carolieto')
            ->setPassword('c545b80bada39a160759d24d758135ec')
            ->setConnectTimeout(3)
            ->setUseTls(false)
            ->setTlsSelfSignedAllowed(true);
            
        $mqtt->connect($connectionSettings, true);
        $mqtt->subscribe('/PUB/#', function ($topic, $message, $retained, $matchedWildcards) {
            /* $fp = fopen("logs.txt", "a+");
            fwrite($fp, "Topic: $topic\n");
            fwrite($fp, "Message: $message\n");
            fwrite($fp, "==========\n\n");
            fclose($fp); */
            $device_id = explode("/", $topic);
            $device_id = end($device_id);

            $data = json_decode($message);
            $user = $this->Crud_model->update_data('device_status',$data,array('deviceid'=>$device_id));
        }, 0);
        $mqtt->loop(true);
        // $mqtt->disconnect();
    }
}
