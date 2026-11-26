
<?php
include 'db.php';

$bookings = array();

if (isset($_POST['search'])) {

    $search = $_POST['search_value'];

    $sql = "SELECT bookings.*, events.event_name
            FROM bookings
            LEFT JOIN events
            ON bookings.event_id = events.id
            WHERE bookings.customer_name LIKE ?
            OR bookings.email LIKE ?";

    $stmt = $conn->prepare($sql);

    $value = "%" . $search . "%";

    $stmt->execute(array($value, $value));

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Booking</title>
</head>
<body>

<h1>Search Booking</h1>

<form method="POST" action="">
    <label>Customer Name or Email:</label><br>
    <input type="text" name="search_value" required>
    <br><br>
    <button type="submit" name="search">Search</button>
</form>

<hr>

<h2>Search Results</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Booking ID</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Event Name</th>
        <th>Ticket Quantity</th>
        <th>Booking Status</th>
    </tr>

    <?php if (count($bookings) > 0) { ?>

        <?php foreach ($bookings as $booking) { ?>
        <tr>
            <td><?php echo htmlspecialchars($booking['booking_id']); ?></td>
            <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($booking['email']); ?></td>
            <td><?php echo htmlspecialchars(isset($booking['event_name']) ? $booking['event_name'] : 'Unknown'); ?></td>
            <td><?php echo htmlspecialchars($booking['ticket_quantity']); ?></td>
            <td><?php echo htmlspecialchars($booking['booking_status']); ?></td>
        </tr>
        <?php } ?>

    <?php } elseif (isset($_POST['search'])) { ?>

        <tr>
            <td colspan="6">No Booking Found!</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
