<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* ADD EVENT */
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO events (title,description,event_date)
         VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt,"sss",$title,$desc,$date);
    mysqli_stmt_execute($stmt);
}

/* DELETE EVENT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM events WHERE id=$id");
}

/* UPDATE EVENT */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];

    $stmt = mysqli_prepare($conn,
        "UPDATE events SET title=?, description=?, event_date=? WHERE id=?");
    mysqli_stmt_bind_param($stmt,"sssi",$title,$desc,$date,$id);
    mysqli_stmt_execute($stmt);
}
?>

<h2>Manage Events</h2>

<form method="post">
Title: <input type="text" name="title" required><br><br>
Description: <textarea name="description" required></textarea><br><br>
Date: <input type="date" name="event_date" required><br><br>
<button type="submit" name="add">Add Event</button>
</form>

<hr>

<h3>Existing Events</h3>

<?php
$result = mysqli_query($conn,"SELECT * FROM events");

while($row = mysqli_fetch_assoc($result)){
?>

<form method="post">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
Title: <input type="text" name="title"
value="<?php echo $row['title']; ?>"><br>
Description:
<textarea name="description"><?php echo $row['description']; ?></textarea><br>
Date:
<input type="date" name="event_date"
value="<?php echo $row['event_date']; ?>"><br>
<button type="submit" name="update">Update</button>
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
<hr>
</form>

<?php } ?>