<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'berita_acara';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('DB Error: ' . $conn->connect_error);
}
