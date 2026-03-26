<?php
include 'db_connect.php';
include 'mail_config.php'; // 🔥 important

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$availability = $_POST['availability'];
$service = $_POST['service'];
$message = $_POST['message'];

// INSERT INTO DB
$sql = "INSERT INTO volunteers (name,email,phone,availability,service,message)
VALUES ('$name','$email','$phone','$availability','$service','$message')";

if($conn->query($sql) === TRUE){

    // 🔥 EMAIL TO ADMIN
    $subject = "New Volunteer Request";
    $body = "
    Name: $name <br>
    Email: $email <br>
    Phone: $phone <br>
    Availability: $availability <br>
    Service: $service <br>
    Message: $message
    ";

    sendMail("sharanyaoldagehome@gmail.com", $subject, $body);

    echo "<script>alert('Submitted Successfully'); window.location='volunteer.html';</script>";

} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>