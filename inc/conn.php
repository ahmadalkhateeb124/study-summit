<?php
date_default_timezone_set('Asia/Amman');
session_start();
$url = $_SERVER['HTTP_HOST'];
if ($url == 'localhost') {
    // $conn = mysqli_connect("localhost", "root", "", "kayan_tech_db");
    $base_url = "http://localhost/study-summit/";
    $base_path = $_SERVER['DOCUMENT_ROOT'] . '/study-summit/';
} else {
    // $conn = mysqli_connect("localhost", "u366180362_k14ncom", "KayanTechCo@2002#", "u366180362_KayanTechCo");
    $base_url = "https://study-summit.com/";
    $base_path = $_SERVER['DOCUMENT_ROOT'];
}
// if (!$conn) {
//     die("Connection failed: " . mysqli_connect_error());
// }


// Check if 'lang' cookie is set
if (!isset($_COOKIE['lang'])) {
    // Set default language to 'Ar' if cookie is not set
    $lang = 'En';
    // Set 'lang' cookie with default language
    if (!setcookie('lang', $lang, time() + (86400 * 30), "/")) {
        // Handle cookie setting error gracefully
        // You might want to log the error or display a message to the user
        echo "Failed to set language cookie.";
    }
} else {
    // Retrieve language preference from cookie
    $lang = $_COOKIE['lang'];
}
function CheckLang($arabicText, $englishText)
{
    // Check language preference from cookie
    $lang = isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'En';
    // Return text based on language preference
    return $lang == 'Ar' ? $arabicText : $englishText;
}
