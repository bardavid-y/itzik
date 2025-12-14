<?php 
include "conn.php"; 
include "header.php"; 


?>
<?php
if (isset($_SESSION['error'])) {
    echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
    unset($_SESSION['error']);
}
?>
<div class="container">
    <div class="card">
        <form action="login.php" method="POST">
    <label>שם משתמש</label><br>
    <input type="text" name="username" required><br><br>

    <label>סיסמה</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>
     
    <div class="card">
        </p>
    </div>
</div>



<?php 
include "footer.php";
?>