<?php
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$requestUrl = isset($_GET['url']) ? trim($_GET['url']) : '/';
$requestUrl = $requestUrl === '' ? '/' : strtolower($requestUrl);
$page = ($requestUrl === '/' || $requestUrl === 'home') ? 'home' : $requestUrl;
$SP = isset($_GET['puid']) ? $_GET['puid'] : '';
$path = 'pages/' . $requestUrl . '.php';
switch ($requestUrl) {
    case '/':
    case 'home':
        include_once 'inc/conn.php';
        include_once 'parts/header.php';
        include_once 'parts/navbar.php';
        include_once 'pages/home.php';
        include_once 'parts/footer.php';
        break;
    default:
        if (file_exists($path)) {
            include_once 'inc/conn.php';
            include_once 'parts/header.php';
            include_once 'parts/navbar.php';
            include_once $path;
            include_once 'parts/footer.php';
        } else {
            include_once 'inc/conn.php';
            include_once 'parts/header.php';
            include_once 'pages/404.php';
            include_once 'parts/footer.php';
        }
        break;
}

ob_end_flush();