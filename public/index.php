<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

require_once __DIR__ . '/../src/Router.php';

use Src\Router;

// Ambil method dan URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Hapus folder project dan public dari URI
$uri = str_replace(['/www/API_PHP_NATIVE/public', '/API_PHP_NATIVE/public', '/public'], '', $uri);
$uri = strtok($uri, '?'); // hilangkan query string

// Pastikan URI selalu diawali "/"
$uri = '/' . trim($uri, '/');

// Jalankan router statis
Router::route($method, $uri);
