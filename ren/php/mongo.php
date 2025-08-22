<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php'; // fixed path

use MongoDB\Client;

function getMongo(): Client {
    $uri = 'mongodb+srv://meugenem1409:gB1meUPB8ZvflFsI@cluster0.b1rtq6b.mongodb.net/?retryWrites=true&w=majority&appName=Cluster0';
    return new Client($uri, ['ssl' => true]);
}

try {
    $client = getMongo();
    $dbs = $client->listDatabases();
    //echo "Connected to MongoDB Atlas! Databases:\n";
    foreach ($dbs as $db) {
      //  echo "- " . $db->getName() . "\n";
    }
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
