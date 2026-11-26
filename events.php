
<?php
include 'db.php';

$sql = "SELECT * FROM events";
$stmt = $conn->prepare($sql);
$stmt->execute();

$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Events</title>
</head>
<body>

    <h1>Event Discovery Platform</h1>
    <h2>Available Events</h2>

    <?php if (count($events) > 0) { ?>

        <?php foreach ($events as $event) { ?>

            <div style="border:1px solid black; padding:15px; margin:10px;">

                <h3><?php echo htmlspecialchars($event['event_name']); ?></h3>

                <p>Category: <?php echo htmlspecialchars($event['category']); ?></p>

                <p>Date: <?php echo htmlspecialchars($event['event_date']); ?></p>

                <p>Location: <?php echo htmlspecialchars($event['location']); ?></p>

                <p>Price: Rs. <?php echo htmlspecialchars($event['price']); ?></p>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No Events Available!</p>

    <?php } ?>

</body>
</html>
