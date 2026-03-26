<?php
include 'db.php';

if(isset($_POST['donate'])){

    $payment_type = $_POST['payment_type'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];

    $stmt = mysqli_prepare($conn,
    "INSERT INTO donation
    (payment_type, donor_name, phone, amount)
    VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt,"sssd",
    $payment_type, $name, $phone, $amount);

    mysqli_stmt_execute($stmt);

    echo "<h2>Thank You for Your Donation!</h2>";
}
?>