<?php
//tell php which MySQL server to connect to, and which database to use
$host = "localhost";
$username = "root";
$password = "";
$database = "acs355_aqua";

// Establish database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>