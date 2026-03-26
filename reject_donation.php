<?php
include 'db_connect.php';

$id = $_GET['id'];

$conn->query("UPDATE donations SET status='rejected' WHERE id=$id");

header("Location: admin.php");
?>