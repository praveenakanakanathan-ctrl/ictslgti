<?php
$conn = new mysqli("localhost", "root", "1234", "social_media");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>