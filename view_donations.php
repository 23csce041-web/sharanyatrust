<?php
$conn = new mysqli("localhost", "root", "", "oldagehome");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM donations");
?>

<h2>Donation Details</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Payment Type</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Amount</th>
    <th>Date</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['payment_type']."</td>
        <td>".$row['name']."</td>
        <td>".$row['phone']."</td>
        <td>".$row['amount']."</td>
        <td>".$row['date']."</td>
    </tr>";
}
?>

</table>

<?php
$conn->close();
?>
