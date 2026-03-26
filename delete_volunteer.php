<?php
include 'db_connect.php';

$id=$_GET['id'];

$conn->query("DELETE FROM volunteers WHERE id=$id");

header("Location: admin.php");
?>