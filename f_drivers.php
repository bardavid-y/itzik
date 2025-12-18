

<?php 
include "conn.php"; 
include "header.php"; 


?>
<div class="container">
    <div class="card">
       <p> ניהול נהגים</p>
    </div>
</div>
<div class="container">
    <div class="card">
        <p>הוספת נהגים</p>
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


    <button type="submit">הוסף נהג</button>
</form>
    </div>   </div>

<div class="container">
    <div class="card">
<?php 
# $conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "<div class='container'><div class='card'>";

  echo " <table>
        <tr><TH>שם משפחה</TH>
            <TH>שם</TH>
            <TH>ת.ז</TH>
            <TH>מספר רשיון</TH>
            

        </tr>
               ";
$sql = "SELECT * FROM drivers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
#echo "<table>";
  while($row = $result->fetch_assoc()) {
    echo "<tr><td>". $row["lname"]."</td><td>". $row["fname"]."</td><td>". $row["tzo"]."</td><td>". $row["license"]."</td><td>". $row["id"]." </td></tr>" ;
  }}
?>



</table>

     
    <div class="card">
        </p>
    </div>
</div>
<?php 
include "footer.php";

?>
