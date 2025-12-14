<?php
$host = '127.0.0.1';
$db   = 'glamour';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('DB connect error: '.$conn->connect_error);
}
$conn->set_charset('utf8mb4');
