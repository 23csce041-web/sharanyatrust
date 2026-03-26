<?php
session_start();
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();

        // ✅ HASHED PASSWORD CHECK
        if(password_verify($password, $row['password'])){
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <div class="header-left">
        <img src="images/logo.jpeg" class="logo">
        <h1>SHARANYA HOME FOR AGED WOMEN</h1>
    </div>
</header>

<section class="section">
    <h2 class="form-title">Admin Login</h2>

    <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

    <div class="form-box">
        <form method="POST">

            <div class="form-row">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit">Login</button>

        </form>
    </div>
</section>

<footer class="footer">

    <p class="copy">© 2026 Sharanya Old Age Home</p>
</footer>

</body>
</html>