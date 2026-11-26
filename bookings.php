
<?php
session_start();
include 'db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Fetch bookings using logged-in user's email
$sql = "SELECT bookings.*, events.event_name, events.event_date,
        events.location, events.price
        FROM bookings
        INNER JOIN events ON bookings.event_id = events.id
        WHERE bookings.email = ?
        ORDER BY bookings.booking_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute(array($user_email));

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #333;
        }

        .welcome {
            color: #555;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #343a40;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        .status {
            font-weight: bold;
        }

        .back {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .back:hover {
            background: #0056b3;
        }

        .not-found {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
        }

        @media(max-width: 700px) {
            .container {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php" class="back">Back to Dashboard</a>

    <h2>My Bookings</h2>

    <p class="welcome">
        Welcome, <?php echo htmlspecialchars($user_name); ?>!
    </p>

    <p>
        Email:
        <?php echo htmlspecialchars($user_email); ?>
    </p>

    <?php if (count($bookings) > 0) { ?>

        <table>
            <tr>
                <th>Booking ID</th>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Location</th>
                <th>Ticket Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
            </tr>

            <?php foreach ($bookings as $booking) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($booking['booking_id']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['event_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['event_date']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['location']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['ticket_quantity']); ?>
                    </td>

                    <td>
                        ₹<?php
                        echo htmlspecialchars(
                            $booking['price'] * $booking['ticket_quantity']
                        );
                        ?>
                    </td>

                    <td class="status">
                        <?php echo htmlspecialchars($booking['booking_status']); ?>
                    </td>
                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <div class="not-found">
            No bookings found for your account.
        </div>

    <?php } ?>

</div>

</body>
</html>
