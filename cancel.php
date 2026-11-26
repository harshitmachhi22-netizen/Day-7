
<?php
include 'db.php';

$message = "";

if (isset($_POST['cancel'])) {

    $customer_name = $_POST['customer_name'];

    $sql = "UPDATE bookings
            SET booking_status = 'Cancelled'
            WHERE customer_name = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute(array($customer_name))) {
        if ($stmt->rowCount() > 0) {
            $message = "Booking Cancelled Successfully!";
        } else {
            $message = "Customer Booking Not Found!";
        }
    } else {
        $message = "Cancellation Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cancel Booking</title>
</head>
<body>

<h1>Cancel Booking</h1>

<p><?php echo $message; ?></p>

<form method="POST" action="">
    <label>Customer Name:</label><br>
    <input type="text" name="customer_name" required>
    <br><br>

    <button type="submit" name="cancel">Cancel Booking</button>
</form>

</body>
</html>
