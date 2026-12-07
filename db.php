<?php

$host = 'localhost';
$dbname = 'cosc213';
$dbuser = 'cosc213_user';
$dbpass = 'PassWord123';

try{
    $pdo = new PDO("mysql:host=$host; dbname=$dbname; charset=utf8mb4", $dbuser, $dbpass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

} catch (PDOException $e) {
    die("Could not connect to the database $dbname :" . $e->getMessage());
}