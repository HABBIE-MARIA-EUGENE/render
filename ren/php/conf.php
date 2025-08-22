<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use MongoDB\Client;

// Load .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

/////////////////////////////
// --- MySQL -------------
/////////////////////////////
$mysql_host = $_ENV['MYSQL_HOST'];
$mysql_port = $_ENV['MYSQL_PORT'];
$mysql_db   = $_ENV['MYSQL_DB'];
$mysql_user = $_ENV['MYSQL_USER'];
$mysql_pass = $_ENV['MYSQL_PASS'];
$mysql_ssl_ca = __DIR__ . '/' . $_ENV['MYSQL_SSL_CA'];

try {
    $dsn = "mysql:host=$mysql_host;port=$mysql_port;dbname=$mysql_db;charset=utf8mb4";
    $options = [
        PDO::MYSQL_ATTR_SSL_CA => $mysql_ssl_ca,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ];
    $pdo = new PDO($dsn, $mysql_user, $mysql_pass, $options);
    //echo "✅ MySQL connected!";
} catch (PDOException $e) {
    echo "❌ MySQL connection failed: " . $e->getMessage();
}

/////////////////////////////
// --- Redis -------------
/////////////////////////////
$redis_host = $_ENV['REDIS_HOST'];
$redis_port = $_ENV['REDIS_PORT'];
$redis_user = $_ENV['REDIS_USER'];
$redis_pass = $_ENV['REDIS_PASS'];
$redis_use_tls = filter_var($_ENV['REDIS_USE_TLS'], FILTER_VALIDATE_BOOLEAN);

function getRedis(): Redis {
    global $redis_host, $redis_port, $redis_user, $redis_pass, $redis_use_tls;

    $redis = new Redis();

    $ctx = [
        'ssl' => [
            'SNI_enabled' => true,
            'peer_name' => $redis_host,
        ]
    ];

    $redis->connect(
        $redis_host,
        $redis_port,
        3.0,
        null,
        0,
        0,
        $redis_use_tls ? $ctx : null
    );

    if (!$redis->auth([$redis_user, $redis_pass])) {
        throw new RuntimeException('Redis authentication failed');
    }

    return $redis;
}

/////////////////////////////
// --- MongoDB -------------
/////////////////////////////
function getMongo(): Client {
    $uri = $_ENV['MONGO_URI'];
    return new Client($uri, ['ssl' => true]);
}
