<?php

session_start();

// Allow administrators only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$message = "";

// Update booking status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = (int) ($_POST["booking_id"] ?? 0);
    $newStatus = $_POST["booking_status"] ?? "";

    $allowedStatuses = ["confirmed", "cancelled"];

    if ($bookingId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {

        $message = "Invalid booking information.";

    } else {

        try {

            $sql = "UPDATE bookings
                    SET booking_status = ?
                    WHERE booking_id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$newStatus, $bookingId]);

            if ($stmt->rowCount() > 0) {
                $message = "Booking status updated successfully!";
            } else {
                $message = "Booking was not changed or was not found.";
            }

        } catch (PDOException $e) {

            $message = "Failed to update booking status.";

        }
    }
}

// Retrieve all bookings
$sql = "SELECT
            b.booking_id,
            u.full_name,
            u.email,
            a.business_name,
            s.service_name,
            s.price,
            b.booking_date,
            b.booking_status,
            b.created_at
        FROM bookings b
        INNER JOIN users u ON b.user_id = u.user_id
        INNER JOIN artists a ON b.artist_id = a.artist_id
        INNER JOIN services s ON b.service_id = s.service_id
        ORDER BY b.created_at DESC";

$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Bridal Beauty</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Bridal Beauty</h1>
            <p>Admin Dashboard</p>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="bookings.php">Manage Bookings</a></li>
                <li><a href="services.php">Manage Services</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <section class="page-header">
        <div class="container">
            <h2>Booking Management</h2>
            <p>View and manage customer bookings.</p>
        </div>
    </section>

    <section class="content-section">
        <div class="container">

            <h2>All Bookings</h2>
<?php if (!empty($message)): ?>
    <p role="status">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>                                                                                  
            <p>
                Total Bookings:
                <?php echo count($bookings); ?>
            </p>

            <?php if (count($bookings) > 0): ?>

                <div style="overflow-x: auto;">

                    <table border="1" cellpadding="10" cellspacing="0" width="100%">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Artist</th>
                                <th>Service</th>
                                <th>Price (RWF)</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($bookings as $booking): ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($booking['booking_id']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking['full_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking['email']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking['business_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking['service_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo number_format((float)$booking['price'], 0); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking['booking_date']); ?>
                                    </td>

                                    <td>
    <?php echo htmlspecialchars($booking['booking_status']); ?>
</td>

<td>
    <?php if ($booking['booking_status'] === 'pending'): ?>

        <form method="POST" action="">
            <input
                type="hidden"
                name="booking_id"
                value="<?php echo (int)$booking['booking_id']; ?>"
            >

            <button
                type="submit"
                name="booking_status"
                value="confirmed"
            >
                Confirm
            </button>

            <button
                type="submit"
                name="booking_status"
                value="cancelled"
            >
                Cancel
            </button>
        </form>

    <?php else: ?>

        No action available

    <?php endif; ?>
</td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p>No bookings found.</p>

            <?php endif; ?>

        </div>
    </section>

</main>

<footer class="main-footer">
    <div class="container">
        <p>&copy; 2026 Bridal Beauty. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
?>