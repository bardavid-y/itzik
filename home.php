

<?php

include "conn.php"; 
include "header.php"; 


# session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
<div class="container">
    <div class="card">
       <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
     
    <div class="card"><a href="logout.php">Logout</a>
        </p>
    </div>
</div>
<


<?php 
include "footer.php";
?>


