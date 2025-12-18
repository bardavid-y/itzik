




<?php 
include "conn.php"; 
include "header.php"; 


?><div class="container">
    <div class="card">
       <form action="add.php" method="post">
    <input type="hidden" name="form_type" value="client">

    <label>שם</label>
    <input type="text" name="name" required>

    <label>email</label>
    <input type="text" name="email" required>

    <label>טלפון</label>
    <input type="text" name="tel" required>

    

    <button type="submit">הוסף לקוח</button>
</form>
     
    <div class="card">
        </p>
    </div>
</div>
<?php 
include "footer.php";
?>
