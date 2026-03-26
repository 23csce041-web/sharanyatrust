<?php
include 'db_connect.php';
include 'mail_config.php';

$id = $_GET['id'];

/* GET USER */
$res = $conn->query("SELECT * FROM donations WHERE id=$id");
$row = $res->fetch_assoc();

$name = $row['name'];
$email = $row['email'];
$amount = $row['amount'];

/* UPDATE STATUS */
$conn->query("UPDATE donations SET status='accepted' WHERE id=$id");

/* SEND MAIL TO USER */
$body = "
Dear $name,

Thank you for your support ❤️

Please transfer ₹$amount to:

UPI ID: sharanyatrust@indianbk

After payment, send screenshot.

Regards,
Sharanya Trust
";

sendMail(
    $email,   // 🔥 USER EMAIL
    "Donation Approved",
    $body
);

header("Location: admin.php");
?>