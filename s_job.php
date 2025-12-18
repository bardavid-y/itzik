


<?php 
include "conn.php"; 
include "header.php"; 

# $conn = new mysqli($servername, $username, $password, $dbname);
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
$sql = "SELECT * FROM jobcard";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
#echo "<table>";
  while($row = $result->fetch_assoc()) {
    echo "<tr><td>".date('d/m/y', strtotime($row["date"]))."</td><td>". $row["address"]."</td><td>". $row["target"]."</td><td>". $row["tiket"]."</td><td>". $row["weight"]."</td><td>". $row["Volume"]."</td><td>". $row["customer"]."</td><td>". $row["goods"]."</td><td>". $row["addons"]."</td><td>". $row["price"]."</td><td>". $row["maincoustomer"]."</td><td>". $row["driver"]." </td></tr>" ;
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
