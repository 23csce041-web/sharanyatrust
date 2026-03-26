<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2 class="admin-title">Admin Dashboard</h2>

<a href="admin_logout.php" class="logout-btn">Logout</a>
<a href="admin_events.php" class="logout-btn">Manage Events</a>

<!-- VOLUNTEERS -->
<h2 class="table-title">Volunteers</h2>

<table class="admin-table">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Availability</th>
<th>Service</th>
<th>Message</th>
<th>Time</th>
<th>Action</th>
</tr>

<?php
$res1 = $conn->query("SELECT * FROM volunteers ORDER BY id DESC");

while($row = $res1->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
<td>{$row['phone']}</td>
<td>{$row['availability']}</td>
<td>{$row['service']}</td>
<td>{$row['message']}</td>
<td>{$row['created_at']}</td>
<td>
<a href='delete_volunteer.php?id={$row['id']}' class='delete-btn'>Delete</a>
</td>
</tr>";
}
?>
</table>


<!-- DONATIONS -->
<h2 class="table-title">Donations</h2>

<table class="admin-table">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res2 = $conn->query("SELECT * FROM donations ORDER BY id DESC");

while($row = $res2->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
<td>{$row['phone']}</td>
<td>₹{$row['amount']}</td>
<td>{$row['status']}</td>
<td>";

if($row['status']=="pending"){
echo "
<a href='accept_donation.php?id={$row['id']}' class='accept-btn'>Accept</a>
<a href='reject_donation.php?id={$row['id']}' class='reject-btn'>Reject</a>
";
}else{
echo "Done";
}

echo "</td></tr>";
}
?>
</table>

</body>
</html>