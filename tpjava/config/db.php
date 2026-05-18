<?php
$conn = new mysqli("localhost", "root", "", "elearning");

if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>