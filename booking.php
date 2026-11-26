
<?php
include 'db.php';

$message = "";

// Fetch events
$sql = "SELECT * FROM events";
$stmt = $conn->query($sql);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Save booking
if (isset($_POST['book'])) {

    $name = $_POST['customer_name'];
    $email = $_POST['email'];
    $event_id = $_POST['event_id'];
    $quantity = $_POST['ticket_quantity'];

    $sql = "INSERT INTO bookings
    (customer_name, email, event_id, ticket_quantity, booking_status)
    VALUES (?, ?, ?, ?, 'Pending')";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute(array($name, $email, $event_id, $quantity))) {
        $message = "Booking Successful!";
    } else {
        $message = "Booking Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Booking</title>
</head>
<body>

<h1>Event Booking Form</h1>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Customer Name:</label><br>
    <input type="text" name="customer_name" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Select Event:</label><br>
    <select name="event_id" required>
        <option value="">Choose Event</option>

        <?php foreach ($events as $event) { ?>
            <option value="<?php echo $event['id']; ?>">
                <?php echo htmlspecialchars($event['event_name']); ?>
            </option>
        <?php } ?>

    </select>
    <br><br>

    <label>Ticket Quantity:</label><br>
    <input type="number" name="ticket_quantity" min="1" required>
    <br><br>

    <button type="submit" name="book">Book Now</button>

</form>

</body>
</html>
