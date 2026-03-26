<?php
include 'db_connect.php';

$id = $_POST['id'];
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$res = $conn->query("SELECT * FROM events WHERE id=$id");
$row = $res->fetch_assoc();

unlink("images/events/".$row['image']);

move_uploaded_file($tmp, "images/events/".$image);

$conn->query("UPDATE events SET image='$image' WHERE id=$id");

header("Location: admin_events.php");
?>