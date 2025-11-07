<?php

$db_host = 'localhost';
$db_user = 'root';    
$db_pass = '';       
$db_name = 'db_praktikum'; 
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_error) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>