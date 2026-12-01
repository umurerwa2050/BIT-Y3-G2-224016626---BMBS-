<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$message = "";
$messageType = "";

$userName = $_SESSION["full_name"];
$userEmail = $_SESSION["email"];

// Get all artists from database
$artistSql = "SELECT artist_id, business_name FROM artists";
$artistStmt = $pdo->query($artistSql);
$artists = $artistStmt->fetchAll(PDO::FETCH_ASSOC);

// Get all services from database
$serviceSql = "SELECT service_id, artist_id, service_name, price
               FROM services";
$serviceStmt = $pdo->query($serviceSql);
$services = $serviceStmt->fetchAll(PDO::FETCH_ASSOC);


// Process booking form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Invalid CSRF token. Please refresh the page and try again.");
}

    $artistId = (int) ($_POST["artist_id"] ?? 0);
    $serviceId = (int) ($_POST["service_id"] ?? 0);
    $bookingDate = $_POST["booking_date"] ?? "";

    if ($artistId <= 0 || $serviceId <= 0 || empty($bookingDate)) {

        $message = "Please complete all booking fields.";
        $messageType = "error";

    } else {

        // Check whether the selected artist exists
        $checkArtist = $pdo->prepare(
            "SELECT artist_id FROM artists WHERE artist_id = ?"
        );
        $checkArtist->execute([$artistId]);

        // Check whether the service belongs to that artist
        $checkService = $pdo->prepare(
            "SELECT service_id FROM services
             WHERE service_id = ? AND artist_id = ?"
        );
        $checkService->execute([$serviceId, $artistId]);

        $dateObject = DateTime::createFromFormat("!Y-m-d", $bookingDate);

        if (!$checkArtist->fetch()) {

            $message = "Selected artist does not exist.";
            $messageType = "error";

        } elseif (!$checkService->fetch()) {

            $message = "Please select a valid service for this artist.";
            $messageType = "error";

        } elseif (
            !$dateObject ||
            $dateObject->format("Y-m-d") !== $bookingDate ||
            $bookingDate < date("Y-m-d")
        ) {

            $message = "Please select a valid future booking date.";
            $messageType = "error";

        } else {

            try {

                $sql = "INSERT INTO bookings
                        (user_id, artist_id, service_id, booking_date)
                        VALUES (?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $_SESSION["user_id"],
                    $artistId,
                    $serviceId,
                    $bookingDate
                ]);

                $message = "Booking submitted successfully! Your booking is pending confirmation.";
                $messageType = "success";

            } catch (PDOException $e) {

                $message = "Booking failed. Please try again.";
                $messageType = "error";

            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn how to book bridal makeup services online.">
    <title>Bookings | Bridal Beauty</title>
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
                    <li>
    <a href="my-bookings.php">My Bookings</a>
</li>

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
                <h2>Book Your Makeup Appointment</h2>
                <p>Plan your beauty experience with Bridal Beauty.</p>
            </div>
        </section>

        <section class="content-section">
            <div class="container">

                <h2>How Online Booking Works</h2>

                <div class="card-container">

                    <div class="service-card">
                        <h3>Step 1: Choose an Artist</h3>
                        <p>
                            Explore available makeup artists and
                            select your preferred professional.
                        </p>
                    </div>

                    <div class="service-card">
                        <h3>Step 2: Select a Service</h3>
                        <p>
                            Choose the makeup service that matches
                            your wedding or special occasion.
                        </p>
                    </div>

                    <div class="service-card">
                        <h3>Step 3: Select a Date</h3>
                        <p>
                            Choose your preferred appointment date
                            and time.
                        </p>
                    </div>

                    <div class="service-card">
                        <h3>Step 4: Confirm Your Booking</h3>
                        <p>
                            Submit your booking details and wait
                            for confirmation from the artist.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <section class="content-section">
            <div class="container">
                <h2>Important Booking Information</h2>

                <ul>
                    <li>Choose an artist who provides your preferred service.</li>
                    <li>Provide the correct appointment date and time.</li>
                    <li>Check the artist's availability before booking.</li>
                    <li>Wait for booking confirmation.</li>
                </ul>
            </div>
        </section>

        <section class="booking-section">
            <div class="container">
                
<form id="booking-form" method="POST" action="" novalidate>
   <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8'); ?>"
> 
    <h2>Book a Makeup Artist</h2>

    <label for="bride-name">Your Name</label>
    <input
        type="text"
        id="bride-name"
        name="bride_name"
        value="<?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>"
        readonly
    >

    <label for="email">Email Address</label>
    <input
        type="email"
        id="email"
        name="email"
        value="<?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?>"
        readonly
    >

    <label for="artist_id">Choose Makeup Artist</label>
    <select id="artist_id" name="artist_id" required>
        <option value="">Select an artist</option>

        <?php foreach ($artists as $artist): ?>
            <option value="<?php echo $artist['artist_id']; ?>">
                <?php echo htmlspecialchars($artist['business_name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="service_id">Choose Makeup Service</label>
    <select id="service_id" name="service_id" required>
        <option value="">Select a service</option>

        <?php foreach ($services as $service): ?>
            <option
                value="<?php echo $service['service_id']; ?>"
                data-artist-id="<?php echo $service['artist_id']; ?>"
            >
                <?php
                echo htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8');
                echo " - RWF " . number_format((float)$service['price'], 0);
                ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="booking-date">Booking Date</label>
    <input
        type="date"
        id="booking-date"
        name="booking_date"
        min="<?php echo date('Y-m-d'); ?>"
        required
    >

    <button type="submit">Submit Booking</button>

    
            </div>
        </section>
<?php if (!empty($message)): ?>
    <p
        id="form-message"
        role="status"
        aria-live="polite"
        style="
            display: block;
            padding: 12px;
            margin-top: 15px;
            border-radius: 6px;
            font-weight: bold;
            background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>;
            color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>;
        "
    >
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php else: ?>
    <p id="form-message" role="status" aria-live="polite"></p>
<?php endif; ?>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2026 Bridal Beauty. All Rights Reserved.</p>
        </div>
    </footer>

<script src="../js/validation.js?v=5"></script>
</body>
</html>