<?php
header("Content-Type: text/html; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "users_db");

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
