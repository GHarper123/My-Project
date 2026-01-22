<?php
$host = "localhost";
$user = "root"; // default for XAMPP/WAMP, change if needed
$pass = "";     // default for XAMPP/WAMP, change if needed
$dbname = "your_db_name"; // must match your local database

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$to = "geraldotieno49@gmail.com";




