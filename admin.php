
<?php
include 'db.php';

$message = "";
$editEvent = null;

/* ADD EVENT */
if (isset($_POST['add_event'])) {

    $event_name = $_POST['event_name'];
    $category = $_POST['category'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    $sql = "INSERT INTO events
            (event_name, category, event_date, location, price)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array(
        $event_name,
        $category,
        $event_date,
        $location,
        $price
    ));

    header("Location: admin.php?msg=added");
    exit();
}

/* UPDATE EVENT */
if (isset($_POST['update_event'])) {

    $id = $_POST['id'];
    $event_name = $_POST['event_name'];
    $category = $_POST['category'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    $sql = "UPDATE events SET
            event_name = ?,
            category = ?,
            event_date = ?,
            location = ?,
            price = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array(
        $event_name,
        $category,
        $event_date,
        $location,
        $price,
        $id
    ));

    header("Location: admin.php?msg=updated");
    exit();
}

/* DELETE EVENT */
if (isset($_POST['delete_event'])) {

    $id = $_POST['id'];

    $sql = "DELETE FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array($id));

    header("Location: admin.php?msg=deleted");
    exit();
}

/* SUCCESS MESSAGE */
if (isset($_GET['msg'])) {

    if ($_GET['msg'] == "added") {
        $message = "Event Added Successfully!";
    } elseif ($_GET['msg'] == "updated") {
        $message = "Event Updated Successfully!";
    } elseif ($_GET['msg'] == "deleted") {
        $message = "Event Deleted Successfully!";
    }
}

/* FETCH EVENT FOR EDIT */
if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute(array($id));

    $editEvent = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* FETCH ALL EVENTS */
$stmt = $conn->prepare("SELECT * FROM events ORDER BY id DESC");
$stmt->execute();

$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main-content">

    <header>
        <h2>Event Management</h2>
        <p>Add, Edit and Delete Events</p>
    </header>

    <?php if ($message != "") { ?>
        <p style="background:#d4edda;padding:12px;color:green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <!-- ADD / EDIT EVENT FORM -->

    <section class="content-section">

        <h2>
            <?php echo $editEvent ? "Edit Event" : "Add New Event"; ?>
        </h2>

        <form method="POST" action="admin.php" class="booking-form">

            <?php if ($editEvent) { ?>
                <input type="hidden" name="id"
                value="<?php echo $editEvent['id']; ?>">
            <?php } ?>

            <label>Event Name</label>
            <input type="text" name="event_name"
            value="<?php echo $editEvent ? htmlspecialchars($editEvent['event_name']) : ''; ?>"
            required>

            <label>Category</label>
            <input type="text" name="category"
            value="<?php echo $editEvent ? htmlspecialchars($editEvent['category']) : ''; ?>"
            required>

            <label>Event Date</label>
            <input type="date" name="event_date"
            value="<?php echo $editEvent ? $editEvent['event_date'] : ''; ?>"
            required>

            <label>Location</label>
            <input type="text" name="location"
            value="<?php echo $editEvent ? htmlspecialchars($editEvent['location']) : ''; ?>"
            required>

            <label>Price</label>
            <input type="number" name="price" min="0" step="0.01"
            value="<?php echo $editEvent ? $editEvent['price'] : ''; ?>"
            required>

            <?php if ($editEvent) { ?>

                <button type="submit" name="update_event">
                    Update Event
                </button>

                <a href="admin.php">Cancel Edit</a>

            <?php } else { ?>

                <button type="submit" name="add_event">
                    Add Event
                </button>

            <?php } ?>

        </form>

    </section>

    <!-- ALL EVENTS -->

    <section class="content-section">

        <h2>All Events</h2>

        <div class="table-container">

            <table class="booking-table">

                <tr>
                    <th>ID</th>
                    <th>Event Name</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($events as $event) { ?>

                <tr>

                    <td><?php echo $event['id']; ?></td>

                    <td><?php echo htmlspecialchars($event['event_name']); ?></td>

                    <td><?php echo htmlspecialchars($event['category']); ?></td>

                    <td><?php echo htmlspecialchars($event['event_date']); ?></td>

                    <td><?php echo htmlspecialchars($event['location']); ?></td>

                    <td>₹<?php echo htmlspecialchars($event['price']); ?></td>

                    <td>

                        <a href="admin.php?edit=<?php echo $event['id']; ?>">
                            Edit
                        </a>

                        <form method="POST" action="admin.php"
                        onsubmit="return confirm('Are you sure you want to delete this event?');">

                            <input type="hidden" name="id"
                            value="<?php echo $event['id']; ?>">

                            <button type="submit" name="delete_event">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                <?php } ?>

                <?php if (count($events) == 0) { ?>

                <tr>
                    <td colspan="7">No Events Found!</td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </section>

    <a href="index.php">Back to Dashboard</a>

</div>

</body>
</html>
