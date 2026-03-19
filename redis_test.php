<?php
require __DIR__.'/vendor/autoload.php';
try {
    $client = new Predis\Client([
        'scheme' => 'tcp',
        'host'   => '127.0.0.1',
        'port'   => 6379,
    ]);
    echo $client->ping() ? "Redis connected!" : "Connection failed";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
