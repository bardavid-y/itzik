

<?php 
include "conn.php"; 
include "header.php"; 


?><div class="container">
    <div class="card">
       <form action="add.php" method="post">
    <input type="hidden" name="form_type" value="drivers">

    <label>שם</label>
    <input type="text" name="fname" required>

    <label>משפחה</label>
    <input type="text" name="lname" required>

    <label>ת.ז</label>
    <input type="text" name="tzo" >

    <label>מספר רישיון</label>
    <input type="text" name="license" >


    <button type="submit">Add Driver</button>
</form>
     
    <div class="card">
        </p>
    </div>
</div>
<?php 
include "footer.php";
?>
