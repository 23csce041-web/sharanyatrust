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
    <title>Manage Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 class="page-title">Manage Events</h2>

<!-- TOP BUTTONS -->
<div class="top-bar">
    <a href="admin.php">Dashboard</a>
    <a href="admin_logout.php">Logout</a>
</div>

<!-- UPLOAD FORM -->
<div class="upload-box">
    <form action="insert_event.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required><br><br>
        <button type="submit" class="btn update">Upload</button>
    </form>
</div>

<!-- SHOW EVENTS -->
<div class="event-grid">

<?php
$res = $conn->query("SELECT * FROM events ORDER BY id DESC");

while($row = $res->fetch_assoc()){
?>
    <div class="event-card">
        <img src="images/events/<?php echo $row['image']; ?>">

        <br>

        <a href="delete_event.php?id=<?php echo $row['id']; ?>" class="btn delete">Delete</a>
    </div>
<?php
}
?>

</div>

</body>
</html>