<?php
session_start();
require "conn.php"; // MySQL connection

$username = $_POST['username'];
$password = $_POST['password'];
echo $username ;
echo $password;

// Prepare SQL
$stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

// Bind results
$stmt->store_result();
$stmt->bind_result($id, $user_name, $db_password);
$stmt->fetch();

if ($stmt->num_rows === 1) {

    // PLAIN TEXT CHECK
    if ($password === $db_password) {

        // Create session
        $_SESSION['user_id']   = $id;
        $_SESSION['user_name'] = $user_name;

        header("Location: home.php");
        exit();
    }
}

// Login failed
$_SESSION['error'] = "Wrong username or password!";
header("Location: error.php");
exit();
?>