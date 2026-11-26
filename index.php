
<?php
session_start();
include 'db.php';

$message = "";
$searchResults = array();

/* BOOK EVENT */
if (isset($_POST['book'])) {

    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $event_id = $_POST['event_id'];
    $ticket_quantity = $_POST['ticket_quantity'];

    $sql = "INSERT INTO bookings
            (customer_name, email, event_id, ticket_quantity, booking_status)
            VALUES (?, ?, ?, ?, 'Pending')";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array(
        $customer_name,
        $email,
        $event_id,
        $ticket_quantity
    ));

    $message = "Event Booked Successfully!";
}

/* UPDATE BOOKING */
if (isset($_POST['update'])) {

    $booking_id = $_POST['booking_id'];
    $booking_status = $_POST['booking_status'];

    $sql = "UPDATE bookings SET booking_status = ?
            WHERE booking_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array($booking_status, $booking_id));

    $message = $stmt->rowCount() > 0 ?
        "Booking Updated Successfully!" :
        "Booking ID not found or status is unchanged!";
}

/* CANCEL BOOKING */
if (isset($_POST['cancel'])) {

    $customer_name = trim($_POST['customer_name']);

    $sql = "UPDATE bookings SET booking_status = 'Cancelled'
            WHERE customer_name = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array($customer_name));

    $message = $stmt->rowCount() > 0 ?
        "Booking Cancelled Successfully!" :
        "Customer not found or booking already cancelled!";
}

/* SEARCH BOOKING */
if (isset($_POST['search'])) {

    $search = trim($_POST['search_value']);

    $sql = "SELECT bookings.*, events.event_name
            FROM bookings
            LEFT JOIN events ON bookings.event_id = events.id
            WHERE bookings.customer_name LIKE ?
            OR bookings.email LIKE ?
            ORDER BY bookings.booking_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array("%".$search."%", "%".$search."%"));

    $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* FETCH EVENTS */
$stmt = $conn->prepare("SELECT * FROM events ORDER BY id DESC");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* FETCH BOOKINGS */
$sql = "SELECT bookings.*, events.event_name
        FROM bookings
        LEFT JOIN events ON bookings.event_id = events.id
        ORDER BY bookings.booking_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* DASHBOARD COUNTS */
$totalEvents = count($events);
$totalBookings = count($bookings);
$pendingBookings = 0;
$confirmedBookings = 0;

foreach ($bookings as $booking) {

    if ($booking['booking_status'] == 'Pending') {
        $pendingBookings++;
    }

    if ($booking['booking_status'] == 'Confirmed') {
        $confirmedBookings++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EventHub Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>Event<span>Hub</span></h2>

    <a href="#home">Home</a>
    <a href="#events">All Events</a>
    <a href="#booking">Book Event</a>
    <a href="#bookings">All Bookings</a>
    <a href="#update">Update Booking</a>
    <a href="#cancel">Cancel Booking</a>
    <a href="#search">Search Booking</a>
    <a href="admin.php">Manage Events</a>
    <a href="my_bookings.php">My Booking</a>

    <?php if (isset($_SESSION['user_id'])) { ?>

        <a href="logout.php">Logout</a>

    <?php } else { ?>

        <a href="register.php">Register</a>
        <a href="login.php">Login</a>

    <?php } ?>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

    <header>

        <h2>Event Management System</h2>

        <p>Welcome to EventHub Dashboard</p>

        <?php if (isset($_SESSION['user_id'])) { ?>

            <h3>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
            </h3>

            <p>You are logged in.</p>

        <?php } else { ?>

            <p>You are not logged in.</p>

            <a href="login.php">Login</a> |
            <a href="register.php">Register</a>

        <?php } ?>

    </header>

    <!-- MESSAGE -->

    <?php if ($message != "") { ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <!-- HOME -->

    <section id="home" class="welcome">

        <h1>Welcome to EventHub!</h1>

        <p>
            Manage events, bookings and customers easily
            from one dashboard.
        </p>

    </section>

    <!-- DASHBOARD CARDS -->

    <section class="dashboard">

        <div class="dashboard-card">
            <h3>Total Events</h3>
            <h1><?php echo $totalEvents; ?></h1>
        </div>

        <div class="dashboard-card">
            <h3>Total Bookings</h3>
            <h1><?php echo $totalBookings; ?></h1>
        </div>

        <div class="dashboard-card">
            <h3>Pending Bookings</h3>
            <h1><?php echo $pendingBookings; ?></h1>
        </div>

        <div class="dashboard-card">
            <h3>Confirmed Bookings</h3>
            <h1><?php echo $confirmedBookings; ?></h1>
        </div>

    </section>

    <!-- ALL EVENTS -->

    <section id="events" class="content-section">

        <h2>All Events</h2>

        <div class="event-container">

            <?php if (count($events) > 0) { ?>

                <?php foreach ($events as $event) { ?>

                    <div class="event-card">

                        <div class="event-icon"></div>

                        <h3>
                            <?php echo htmlspecialchars($event['event_name']); ?>
                        </h3>

                        <p>
                            <strong>Category:</strong>
                            <?php echo htmlspecialchars($event['category']); ?>
                        </p>

                        <p>
                            <strong>Date:</strong>
                            <?php echo htmlspecialchars($event['event_date']); ?>
                        </p>

                        <p>
                            <strong>Location:</strong>
                            <?php echo htmlspecialchars($event['location']); ?>
                        </p>

                        <p>
                            <strong>Price:</strong>
                            ₹<?php echo htmlspecialchars($event['price']); ?>
                        </p>

                        <a href="#booking" class="card-btn">Book Event</a>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No Events Available!</p>

            <?php } ?>

        </div>

    </section>

    <!-- BOOK EVENT -->

    <section id="booking" class="content-section">

        <h2>Book Your Event</h2>

        <form method="POST" action="#booking" class="booking-form">

            <label>Customer Name</label>

            <input type="text"
                   name="customer_name"
                   value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>"
                   required>

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>"
                   required>

            <label>Select Event</label>

            <select name="event_id" required>

                <option value="">Select Event</option>

                <?php foreach ($events as $event) { ?>

                    <option value="<?php echo $event['id']; ?>">

                        <?php echo htmlspecialchars($event['event_name']); ?>

                    </option>

                <?php } ?>

            </select>

            <label>Ticket Quantity</label>

            <input type="number" name="ticket_quantity" min="1" required>

            <button type="submit" name="book">Book Now</button>

        </form>

    </section>

    <!-- ALL BOOKINGS -->

    <section id="bookings" class="content-section">

        <h2>All Booking Records</h2>

        <div class="table-container">

            <table class="booking-table">

                <tr>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Event Name</th>
                    <th>Tickets</th>
                    <th>Status</th>
                </tr>

                <?php if (count($bookings) > 0) { ?>

                    <?php foreach ($bookings as $booking) { ?>

                        <tr>

                            <td><?php echo htmlspecialchars($booking['booking_id']); ?></td>

                            <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>

                            <td><?php echo htmlspecialchars($booking['email']); ?></td>

                            <td>
                                <?php echo htmlspecialchars(
                                    isset($booking['event_name']) ?
                                    $booking['event_name'] : 'Unknown'
                                ); ?>
                            </td>

                            <td><?php echo htmlspecialchars($booking['ticket_quantity']); ?></td>

                            <td><?php echo htmlspecialchars($booking['booking_status']); ?></td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6">No Booking Records Found!</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </section>

    <!-- UPDATE BOOKING -->

    <section id="update" class="content-section">

        <h2>Update Booking Status</h2>

        <form method="POST" action="#update" class="booking-form">

            <label>Booking ID</label>

            <input type="number" name="booking_id" min="1" required>

            <label>Select New Status</label>

            <select name="booking_status" required>

                <option value="">Select Status</option>
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Cancelled">Cancelled</option>

            </select>

            <button type="submit" name="update">Update Booking</button>

        </form>

    </section>

    <!-- CANCEL BOOKING -->

    <section id="cancel" class="content-section">

        <h2>Cancel Booking</h2>

        <form method="POST" action="#cancel" class="booking-form">

            <label>Customer Name</label>

            <input type="text" name="customer_name" required>

            <button type="submit" name="cancel">Cancel Booking</button>

        </form>

        <p>
            Note: All bookings with the entered customer name
            will be cancelled.
        </p>

    </section>

    <!-- SEARCH BOOKING -->

    <section id="search" class="content-section">

        <h2>Search Booking</h2>

        <form method="POST" action="#search" class="booking-form">

            <label>Enter Customer Name or Email</label>

            <input type="text"
                   name="search_value"
                   placeholder="Enter name or email"
                   required>

            <button type="submit" name="search">Search</button>

        </form>

        <?php if (isset($_POST['search'])) { ?>

            <h3>Search Results</h3>

            <div class="table-container">

                <table class="booking-table">

                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Tickets</th>
                        <th>Status</th>
                    </tr>

                    <?php if (count($searchResults) > 0) { ?>

                        <?php foreach ($searchResults as $result) { ?>

                            <tr>

                                <td><?php echo htmlspecialchars($result['booking_id']); ?></td>

                                <td><?php echo htmlspecialchars($result['customer_name']); ?></td>

                                <td><?php echo htmlspecialchars($result['email']); ?></td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        isset($result['event_name']) ?
                                        $result['event_name'] : 'Unknown'
                                    ); ?>
                                </td>

                                <td><?php echo htmlspecialchars($result['ticket_quantity']); ?></td>

                                <td><?php echo htmlspecialchars($result['booking_status']); ?></td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6">No Matching Booking Found!</td>
                        </tr>

                    <?php } ?>

                </table>

            </div>

        <?php } ?>

    </section>

    <!-- FOOTER -->

    <footer>

        <p>© 2026 EventHub | Event Management System</p>

    </footer>

</div>

</body>
</html>
