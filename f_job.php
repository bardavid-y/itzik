

<?php 
include "conn.php"; 
include "header.php"; 


?><div class="container">
    
    <div class="card">
 <form action="add.php" method="post">
    <input type="hidden" name="form_type" value="job">
    <table>
        <tr>
            <TH>תאריך</TH>
            <TH>מוצא</TH>
            <TH>יעד</TH>
            <TH>משקל</TH>
            <TH>נפח</TH>
            <TH>לקוח מקבל</TH>
            <TH> תיאור הטובין</TH>
            <TH>תוספי משימה</TH>
            <TH>מחיר</TH>
            <TH>המזמין</TH>

        </tr>
        <tr>
            <td><input type="date" name="date"  required size="6"></td>
            <td><input type="text" name="address" required size="15"></td>
            <td><input type="text" name="target" size="15"></td>
            <td><input type="text" name="weight" size="4"></td>
            <td> <input type="text" name="Volume" size="4"></td>
            <td><input type="text" name="customer" ></td>
            <td><input type="text" name="goods" ></td>
            <td> <input type="text" name="addons" size="9"></td>
            <td> <input type="text" name="price" size="6"></td>
            <td><input type="text" name="maincoustomer" size="8"></td>


        </tr>

    </table>
      
    

  
    

    <label></label>
    

    <label></label>
    

    <label></label>
    

    <label></label>
   

    <label></label>
    

    <label></label>
    

    <label></label>
   

    <label></label>
     
    


    <button type="submit">הוסף עבודה</button>
</form>
     
    <div class="card">
        </p>
    </div>
</div>
<?php 
include "footer.php";
?>
