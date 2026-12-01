<?php

session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "artist") {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$artistStmt = $pdo->prepare(
    "SELECT artist_id FROM artists WHERE user_id = ?"
);
$artistStmt->execute([$_SESSION["user_id"]]);
$artistId = $artistStmt->fetchColumn();

if (!$artistId) {
    http_response_code(403);
    exit("Your artist account is not linked to an artist profile.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid CSRF token. Please refresh the page and try again.");
    }

    $bookingId = filter_input(INPUT_POST, "booking_id", FILTER_VALIDATE_INT);
    $newStatus = $_POST["booking_status"] ?? "";

    if (!$bookingId || !in_array($newStatus, ["confirmed", "cancelled"], true)) {
        $message = "Invalid booking information.";
    } else {
        $updateStmt = $pdo->prepare(
            "UPDATE bookings
             SET booking_status = ?
             WHERE booking_id = ? AND artist_id = ? AND booking_status = 'pending'"
        );
        $updateStmt->execute([$newStatus, $bookingId, $artistId]);

        $message = $updateStmt->rowCount() > 0
            ? "Booking status updated successfully."
            : "Booking was not changed; it may already be handled or is not assigned to you.";
    }
}

$bookingsStmt = $pdo->prepare(
    "SELECT
        b.booking_id,
        u.full_name,
        u.email,
        s.service_name,
        s.price,
        b.booking_date,
        b.booking_status,
        b.created_at
     FROM bookings b
     INNER JOIN users u ON b.user_id = u.user_id
     INNER JOIN services s ON b.service_id = s.service_id
     WHERE b.artist_id = ?
     ORDER BY b.created_at DESC"
);
$bookingsStmt->execute([$artistId]);
$bookings = $bookingsStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Dashboard | Bridal Beauty</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Bridal Beauty</h1>
            <p>Artist Dashboard</p>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="bookings.php">Manage Bookings</a></li>
                <li><a href="../pages/bookings.php">Book a Service</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <section class="page-header">
        <div class="container">
            <h2>Manage Your Bookings</h2>
            <p>Confirm or cancel bookings made for your artist profile.</p>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <h2>Your Bookings</h2>
            <?php if ($message !== ""): ?>
                <p role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>
            <p>Total Bookings: <?php echo count($bookings); ?></p>

            <?php if ($bookings): ?>
                <div style="overflow-x: auto;">
                    <table border="1" cellpadding="10" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Email</th>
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
                                    <td><?php echo (int) $booking["booking_id"]; ?></td>
                                    <td><?php echo htmlspecialchars($booking["full_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($booking["email"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($booking["service_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo number_format((float) $booking["price"], 0); ?></td>
                                    <td><?php echo htmlspecialchars($booking["booking_date"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($booking["booking_status"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td>
                                        <?php if ($booking["booking_status"] === "pending"): ?>
                                            <form method="POST" action="">
                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    name="booking_id"
                                                    value="<?php echo (int) $booking["booking_id"]; ?>"
                                                >
                                                <button type="submit" name="booking_status" value="confirmed">Confirm</button>
                                                <button type="submit" name="booking_status" value="cancelled">Cancel</button>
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
                <p>No bookings found for your artist profile.</p>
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
