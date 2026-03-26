<?php

$conn = mysqli_connect("localhost", "root", "", "oldagehome");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

echo "Connected Successfully <br>";

$payment_type = $_POST['payment_type'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$amount = $_POST['amount'];
$date = $_POST['date'];

$sql = "INSERT INTO donations (payment_type, name, phone, amount, date)
        VALUES ('$payment_type', '$name', '$phone', '$amount', '$date')";

if (mysqli_query($conn, $sql)) {
    echo "Inserted Successfully!";
} else {
    echo "Insert Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>