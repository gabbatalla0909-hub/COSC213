<?php

$host = 'localhost';
$dbname = 'cosc213';
$dbuser = 'cosc213_user';
$dbpass = 'PassWord123';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try{
    $conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    exit('Database connection error: ' . $e->getMessage());
}