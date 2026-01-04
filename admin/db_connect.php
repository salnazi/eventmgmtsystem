<?php
/**
 * Author : Salim Nazir / JA Square
 * Logic  : Centralized DB Connection with IST Timezone support
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host_name = $_SERVER['HTTP_HOST'];
$is_live = (strpos($host_name, 'jafmarketplace.in') !== false);

if ($is_live) {
    include('../../../../live_db_connect.php');
    $tbl_prefix = 'eventmgmt_';
} else {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'jasquare_ai';
    $tbl_prefix = 'eventmgmt_';
}

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure Tamil characters are handled correctly
mysqli_set_charset($conn, "utf8mb4");

// Set Timezone to IST for India-based operations
date_default_timezone_set('Asia/Kolkata');
mysqli_query($conn, "SET time_zone = '+05:30'");

// Global table prefix variable
$table_prefix = $tbl_prefix;
?>