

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
            <TH>כ.מספר</TH>
            <TH>משקל</TH>
            <TH>נפח</TH>
            <TH>לקוח מקבל</TH>
            <TH> תיאור הטובין</TH>
            <TH>תוספי משימה</TH>
            <TH>מחיר</TH>
            <TH>המזמין</TH>
            <TH>נהג</TH>

        </tr>
        <tr>
            <td><input type="date" name="date"  required size="4"></td>
            <td><input type="text" name="address" required size="15"></td>
            <td><input type="text" name="target" size="15"></td>
             <td><input type="text" name="tiket" size="10"></td>
            <td><input type="text" name="weight" size="4"></td>
            <td> <input type="text" name="Volume" size="4"></td>
            <td><input type="text" name="customer" ></td>
            <td><input type="text" name="goods" ></td>
            <td> <input type="text" name="addons" size="9"></td>
            <td> <input type="text" name="price" size="4"></td>
            <td><select name="maincoustomer" id="maincoustomer">

            <?php
            // select maincoustomer שם מזמין ראשי
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM client";
$result = $conn->query($sql);{



if ($result->num_rows > 0) {
     while($row = $result->fetch_assoc())
    echo "<option value=". $row["name"].">" . $row["name"]. "</option>" ;
      }}      
            ?>

    </td>

            <td><select name="driver" id="driver">

            

            <?php
            // Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM drivers";
$result = $conn->query($sql);{



if ($result->num_rows > 0) {
     while($row = $result->fetch_assoc())
    echo "<option value=". $row["fname"].">" . $row["fname"]. "</option>" ;
      }}      
            ?>
              


            </td>

        </tr>

    </table>
      
    

  
    

     


    <button type="submit">הוסף עבודה</button>
</form>
     
    <div class="card">

    <?php 

   
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "<div class='container'><div class='card'>";

  echo " <table>
        <tr><TH>תאריך</TH>
            <TH>מוצא</TH>
            <TH>יעד</TH>
            <TH>כ.מספר</TH>
            <TH>משקל</TH>
            <TH>נפח</TH>
            <TH>לקוח מקבל</TH>
            <TH> תיאור הטובין</TH>
            <TH>תוספי משימה</TH>
            <TH>מחיר</TH>
            <TH>המזמין</TH>
            <TH>נהג</TH>

        </tr>
               ";
$sql = "SELECT * FROM jobcard ORDER BY id DESC LIMIT 100";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row

  while($row = $result->fetch_assoc()) {
    echo "<tr><td>".date('d/m/y', strtotime($row["date"]))."</td><td>". $row["address"]."</td><td>". $row["target"]."</td><td>". $row["tiket"]."</td><td>". $row["weight"]."</td><td>". $row["Volume"]."</td><td>". $row["customer"]."</td><td>". $row["goods"]."</td><td>". $row["addons"]."</td><td>". $row["price"]."</td><td>". $row["maincoustomer"]."</td><td>". $row["driver"]." </td></tr>" ;
  }}
?>
</table>

    
    
        </p>
    </div>
</div>
<?php 
include "footer.php";
?>
