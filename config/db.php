<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "email_auth_db";

$conn = new mysqli(hostname: $servername, username: $username, password: $password, database: $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>