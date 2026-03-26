<?php
include 'db_connect.php';

// Check if ID is provided
if(!isset($_GET['id'])){
    die("No volunteer ID provided");
}

$id = $_GET['id'];

// Fetch existing volunteer data
$result = $conn->query("SELECT * FROM volunteers WHERE id = $id");
if($result->num_rows == 0){
    die("Volunteer not found");
}

$volunteer = $result->fetch_assoc();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $availability = $_POST['availability'];
    $skills = $_POST['skills'];
    $message = $_POST['message'];

    $sql = "UPDATE volunteers SET 
            name='$name',
            email='$email',
            phone='$phone',
            availability='$availability',
            skills='$skills',
            message='$message'
            WHERE id=$id";

    if($conn->query($sql) === TRUE){
        header("Location: admin.php"); // redirect back to dashboard
        exit;
    } else {
        echo "Error updating volunteer: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Volunteer</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { display: flex; flex-direction: column; width: 400px; gap: 10px; }
        input, textarea { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px; background: #ff4d79; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Update Volunteer</h2>

<form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?= $volunteer['name'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $volunteer['email'] ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= $volunteer['phone'] ?>">

    <label>Availability</label>
    <input type="text" name="availability" value="<?= $volunteer['availability'] ?>">

    <label>Skills</label>
    <textarea name="skills"><?= $volunteer['skills'] ?></textarea>

    <label>Message</label>
    <textarea name="message"><?= $volunteer['message'] ?></textarea>

    <button type="submit">Update Volunteer</button>
</form>

</body>
</html>