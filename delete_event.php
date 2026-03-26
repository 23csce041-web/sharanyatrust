<?php
include 'db_connect.php';

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM events WHERE id=$id");
$row = $res->fetch_assoc();

unlink("images/events/".$row['image']);

$conn->query("DELETE FROM events WHERE id=$id");

header("Location: admin_events.php");
?>