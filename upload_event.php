<?php
include 'db_connect.php';

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "images/events/".$image);

$conn->query("INSERT INTO events (image) VALUES ('$image')");

header("Location: admin_events.php");
?>