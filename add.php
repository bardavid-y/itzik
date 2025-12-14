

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
        $license = $_POST[''] ?? '';

        $stmt = $conn->prepare(
            "INSERT INTO drivers (fname, lname, tzo, license) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssis", $fname, $lname, $tzo, $license);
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
    

    /* ================= CUSTOMERS ================= */
    case "customers":
        $name  = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';

        $stmt = $conn->prepare(
            "INSERT INTO customers (name, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $name, $email);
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
