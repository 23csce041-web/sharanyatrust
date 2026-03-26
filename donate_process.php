<?php
include 'db_connect.php';
include 'mail_config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$amount = $_POST['amount'];

/* INSERT */
$stmt = $conn->prepare("INSERT INTO donations (name,email,phone,amount) VALUES (?,?,?,?)");
$stmt->bind_param("sssi",$name,$email,$phone,$amount);
$stmt->execute();

/* EMAIL TO ADMIN */
$body = "
New Donation Request

Name: $name
Email: $email
Phone: $phone
Amount: ₹$amount
";

sendMail(
    "sharanyaoldagehome@gmail.com",
    "New Donation Request",
    $body
);

echo "<script>alert('Request sent! Wait for approval');window.location='index.html';</script>";
?>