<?php
require 'vendor/autoload.php';

/* use Bluerhinos\phpMQTT;

set_time_limit(0);
ini_set('max_execution_time', -1);

$server = '134.209.148.252'; // Replace with your MQTT broker's address.
$port = 1883; // MQTT broker port (usually 1883).
$username = 'carolieto'; // If authentication is required.
$password = 'c545b80bada39a160759d24d758135ec'; // If authentication is required.
$client_id = 'php_mqtt_client'; // A unique client ID for your MQTT client.
$topic = '/PUB/#'; // Replace with the MQTT topic you want to subscribe to.

$mqtt = new phpMQTT($server, $port, $client_id);

if (!$mqtt->connect(true, NULL, $username, $password)) {
    exit(1);
}

// while (true) {
    $msg = $mqtt->subscribeAndWaitForMessage($topic, 1);
    echo $msg;exit;
    // Extract the last topic part from the received message
    $topicParts = explode('/', $msg['topic']); // Split the topic by '/'
    $lastTopicPart = end($topicParts); // Get the last part of the topic

    // Log the last topic and message
    $fp = fopen("logs.txt", "a+");
    fwrite($fp, "Last Topic: $lastTopicPart\n");
    fwrite($fp, "Message: {$msg['message']}\n");
    fwrite($fp, "==========\n\n");
    fclose($fp);
// }

$mqtt->close(); */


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

    
}, 0);
$mqtt->loop(true);
$mqtt->disconnect();
