<?php
include 'db_connect.php';

if(!isset($_GET['id'])){
    die("No donation ID provided");
}

$id = $_GET['id'];

// Fetch existing data
$result = $conn->query("SELECT * FROM donations WHERE id = $id");
if($result->num_rows == 0){
    die("Donation not found");
}
$donation = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $donor_id = $_POST['donor_id'];
    $name = $_POST['name'];
    $phone_no = $_POST['phone_no'];
    $amount_donated = $_POST['amount_donated'];
    $transaction_id = $_POST['transaction_id'];

    $sql = "UPDATE donations SET donor_id='$donor_id', name='$name', phone_no='$phone_no', amount_donated='$amount_donated', transaction_id='$transaction_id' WHERE id=$id";

    if($conn->query($sql) === TRUE){
        header("Location: admin.php"); // redirect back to dashboard
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Donation</title>
</head>
<body>
<h2>Update Donation</h2>
<form method="POST">
<input type="text" name="donor_id" value="<?= $donation['donor_id'] ?>" required>
<input type="text" name="name" value="<?= $donation['name'] ?>" required>
<input type="text" name="phone_no" value="<?= $donation['phone_no'] ?>" required>
<input type="number" name="amount_donated" value="<?= $donation['amount_donated'] ?>" required>
<input type="text" name="transaction_id" value="<?= $donation['transaction_id'] ?>" required>
<button type="submit">Update</button>
</form>
</body>
</html>