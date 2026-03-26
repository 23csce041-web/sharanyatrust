<?php
if(!isset($_POST['payment_type'])){
    header("Location: donate.php");
    exit();
}

$payment_type = $_POST['payment_type'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Details</title>
</head>
<body>

<h2>Donor Details</h2>

<p>Payment Method: <b><?php echo $payment_type; ?></b></p>

<form action="save_donation.php" method="post">
    
    <input type="hidden" name="payment_type" 
    value="<?php echo $payment_type; ?>">

    Name: <input type="text" name="name" required><br><br>

    Phone: <input type="text" name="phone" required><br><br>

    Amount: <input type="number" name="amount" required><br><br>

    <button type="submit" name="donate">Donate Now</button>

</form>

</body>
</html>