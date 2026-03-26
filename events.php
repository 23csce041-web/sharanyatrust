<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="main-header">
    <div class="header-left">
        <img src="images/logo.jpeg" class="logo">
        <h1>SHARANYA HOME FOR AGED WOMEN</h1>
    </div>

    <nav class="header-right">
        <a href="index.html">Home</a>
        <a href="about.html">About</a>
        <a href="events.php">Events</a>
        <a href="donations.php">Donate</a>
        <a href="volunteer.html">Volunteer</a>
    </nav>
</header>

<!-- EVENTS -->
<div class="cards-container">

<?php
$folder = "images/events/";
$files = scandir($folder);

foreach($files as $file){
    if($file != "." && $file != ".."){
        echo "
        <div class='card'>
            <img src='$folder$file' alt='Event Image'>
        </div>
        ";
    }
}
?>

</div>

<<!-- FOOTER -->
<footer class="footer">

<div class="footer-container">

<div class="footer-left">
    <div class="footer-brand">
        <img src="images/logo.jpeg" class="footer-logo" alt="Logo">
        <h3>Sharanya Home for Aged Women</h3>
    </div>
    <p>Providing love, care and dignity to elderly women.</p>
</div>
<div class="footer-right">
<h4>Contact</h4>

<p>
Sharanya Home for Aged Women<br>
Run by Sharanya Trust (Regd.)<br>
Home: 5/639-C, 19th Cross St., Bharathipuram,<br>
Karuppayoorani, Madurai - 20
</p>
<p>  Email: sharanyaoldagehome@gmail.com</p>
<p>  Cell: 80125 89950</p>

</div>

</div>

<div class="footer-bottom">
<a href="index.html">Home</a>
<a href="about.html">About</a>
<a href="events.php">Events</a>
<a href="donations.php">Donate</a>
<a href="volunteer.html">Volunteer</a>
</div>

<p class="copy">© 2026 Sharanya Old Age Home</p>

</footer>

</body>
</html>