<?php
date_default_timezone_set('Asia/Amman');
session_start();
$url = $_SERVER['HTTP_HOST'];
if ($url == 'localhost') {
    $base_url = "http://localhost/study-summit/";
    $base_path = $_SERVER['DOCUMENT_ROOT'] . '/study-summit/';
} else {
    $base_url = "https://study-summit.com/";
    $base_path = $_SERVER['DOCUMENT_ROOT'];
}

if (!isset($_COOKIE['lang'])) {
    $lang = 'En';
    setcookie('lang', $lang, time() + (86400 * 30), "/");
} else {
    $lang = ucfirst(strtolower($_COOKIE['lang']));
}

function getLang()
{
    return isset($_COOKIE['lang']) ? ucfirst(strtolower($_COOKIE['lang'])) : 'En';
}

function CheckLang($arabicText, $englishText)
{
    return getLang() === 'Ar' ? $arabicText : $englishText;
}

function isActive($link, $page)
{
    return strtolower($link) === strtolower($page) ? 'active' : '';
}
