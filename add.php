

<?php 
include "conn.php"; 
include "header.php"; 


?>
<?php
if (!isset($_POST['form_type'])) {
    die("No form type");
}

$formType = $_POST['form_type'];

switch ($formType) {

    /* ================= DRIVERS ================= */
    case "drivers":
        $fname = $_POST['fname'] ?? '';
        $lname = $_POST['lname'] ?? '';
        $tzo = $_POST['tzo'] ?? '';
        $license = $_POST['license'] ?? '';

        $stmt = $conn->prepare(
            "INSERT INTO drivers (fname, lname, tzo, license) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssis", $fname, $lname, $tzo, $license);
        // Define the target URL
$redirect_url = "f_drivers.php";

// Redirect the browser
header("Location: " . $redirect_url);

        break;
    
    /* ================= client ================= */
    case "client":
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $tel = $_POST['tel'] ?? '';
       

        $stmt = $conn->prepare(
            "INSERT INTO client (name, email, tel) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $name, $email, $tel);
        break;
    

    /* ================= job ================= */
    case "job-1":
        $date  = $_POST['date'] ?? '';
        $address = $_POST['address'] ?? '';
        $target = $_POST['target'] ?? '';
        $tiket = $_POST['tiket'] ?? '';
        $weight = $_POST['weight'] ?? '';
        $Volume = $_POST['Volume'] ?? '';
        $customer = $_POST['customer'] ?? '';
        $goods = $_POST['goods'] ?? ''; 
        $addons = $_POST['addons'] ?? '';
        $price = $_POST['price'] ?? '';
        $maincoustomer = $_POST['maincoustomer'] ?? '';
        $driver = $_POST['driver'] ?? '';
    


        $stmt = $conn->prepare(
            "INSERT INTO jobcard (date, address, target, target, tiket, Volume, customer, goods, addons, price, maincoustomer, driver, ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiiisssiss", $date, $address, $target, $tiket, $weight, $Volume, $customer, $goods, $addons, $price, $maincoustomer, $driver);
        break;



     /* ================= job ================= */
    case "job":
        $date  = $_POST['date'] ?? '';
        $address = $_POST['address'] ?? '';
        $target = $_POST['target'] ?? '';
        $tiket = $_POST['tiket'] ?? '';
        $weight = $_POST['weight'] ?? '';
        $Volume = $_POST['Volume'] ?? '';
        $customer = $_POST['customer'] ?? '';
        $goods = $_POST['goods'] ?? ''; 
        $addons = $_POST['addons'] ?? '';
        $price = $_POST['price'] ?? '';
        $maincoustomer = $_POST['maincoustomer'] ?? '';
        $driver = $_POST['driver'] ?? '';
    


        $stmt = $conn->prepare(
            "INSERT INTO jobcard (date, address, target, tiket, weight, Volume, customer, goods, addons, price, maincoustomer, driver) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiiisssiss", $date, $address, $target, $tiket, $weight, $Volume, $customer, $goods, $addons, $price, $maincoustomer, $driver);

        $redirect_url = "f_job.php";
        header("Location: " . $redirect_url);
        break;
   
    /* ================= USERS ================= */
    case "users":
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare(
            "INSERT INTO user (username, password) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $username, $password);
        break;

    default:
        die("Unknown form type");
}

/* ===== EXECUTE ===== */
if ($stmt->execute()) {
    echo "Record added successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

<div class="container">
    <div class="card">
       
     
    <div class="card">
        </p>
    </div>
</div>
<?php 
include "footer.php";
?>
