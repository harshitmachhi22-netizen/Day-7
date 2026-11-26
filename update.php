
<?php
include 'db.php';

$message = "";

if (isset($_POST['update'])) {

    $booking_id = $_POST['booking_id'];
    $status = $_POST['booking_status'];

    $sql = "UPDATE bookings
            SET booking_status = ?
            WHERE booking_id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute(array($status, $booking_id))) {
        $message = "Booking Status Updated Successfully!";
    } else {
        $message = "Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Booking</title>
</head>
<body>

<h1>Update Booking Status</h1>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Booking ID:</label><br>
    <input type="number" name="booking_id" required>
    <br><br>

    <label>Booking Status:</label><br>

    <select name="booking_status">
        <option value="Pending">Pending</option>
        <option value="Confirmed">Confirmed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <br><br>

    <button type="submit" name="update">Update Status</button>

</form>

</body>
</html>
