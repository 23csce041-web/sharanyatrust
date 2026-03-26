<?php
$conn = new mysqli("localhost", "root", "", "sharanyadb");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>