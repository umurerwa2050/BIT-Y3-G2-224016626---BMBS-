
<?php

session_start();

// Only logged-in users can view their bookings
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

// Retrieve bookings belonging to the logged-in user
$sql = "SELECT
            b.booking_id,
            a.business_name,
            s.service_name,
            s.price,
            b.booking_date,
            b.booking_status,
            b.created_at
        FROM bookings b
        INNER JOIN artists a ON b.artist_id = a.artist_id
        INNER JOIN services s ON b.service_id = s.service_id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$_SESSION["user_id"]]);

$myBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Bridal Beauty</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Bridal Beauty</h1>
            <p>Your Beauty, Our Passion</p>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="../index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="artists.html">Artists</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="bookings.php">Bookings</a></li>
                <li><a href="my-bookings.php">My Bookings</a></li>
                <?php if ($_SESSION["role"] === "admin"): ?>
    <li>
        <a href="../admin/bookings.php">Admin Dashboard</a>
    </li>
<?php endif; ?>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <section class="page-header">
        <div class="container">
            <h2>My Bookings</h2>
            <p>View and track your makeup appointments.</p>
        </div>
    </section>

    <section class="content-section">
        <div class="container">

            <h2>My Booking History</h2>

            <p>
                Total My Bookings:
                <?php echo count($myBookings); ?>
            </p>

            <?php if (count($myBookings) > 0): ?>

                <div style="overflow-x: auto;">

                    <table border="1" cellpadding="10" cellspacing="0" width="100%">

                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Makeup Artist</th>
                                <th>Service</th>
                                <th>Price (RWF)</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($myBookings as $booking): ?>

                                <tr>
                                    <td>
                                        <?php echo (int)$booking['booking_id']; ?>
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
    <span class="status-badge status-<?php echo htmlspecialchars($booking['booking_status']); ?>">
   <?php
$status = $booking['booking_status'];

if ($status === 'pending') {
    $color = 'background-color: #fff3cd; color: #856404;';
} elseif ($status === 'confirmed') {
    $color = 'background-color: #d4edda; color: #155724;';
} elseif ($status === 'cancelled') {
    $color = 'background-color: #f8d7da; color: #721c24;';
} else {
    $color = 'background-color: #eeeeee; color: #333333;';
}
?>

<span style="
    display: inline-block;
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: 600;
    <?php echo $color; ?>
">
    <?php echo ucfirst(htmlspecialchars($status)); ?>
</span>
    </span>
</td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p>You have not made any bookings yet.</p>

                <a href="bookings.php" class="btn">
                    Make a Booking
                </a>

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