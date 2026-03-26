<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donate</title>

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

<!-- FORM -->
<section class="section">

<h2 class="form-title">Make a Donation</h2>

<div class="form-box">

<form action="donate_process.php" method="POST">

<div class="form-row">
<label>Name</label>
<input type="text" name="name" required>
</div>

<div class="form-row">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-row">
<label>Phone</label>
<input type="text" name="phone" required>
</div>

<div class="form-row">
<label>Amount (₹)</label>
<input type="number" name="amount" required>
</div>

<button type="submit">Donate</button>

</form>

</div>
</section>

<!-- FOOTER -->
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
</body>
</html>