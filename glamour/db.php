<?php
$host = '127.0.0.1';
$db = 'glamour';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
die('Database connect error: ' . $conn->connect_error);
}
$conn->set_charset($charset);