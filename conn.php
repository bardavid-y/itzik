<?php
$host = "localhost";      // or server IP
$user = "root";
$pass = "";
$db   = "itzik";       // database name

$conn = new mysqli($host, $user, $pass, $db, );
$conn->set_charset("utf8mb4");  //תמיכה בעיברית לממסד נתונים

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!";
?>