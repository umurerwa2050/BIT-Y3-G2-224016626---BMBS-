<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";


$message = "";
$messageType = "";

$editService = null;

// Get service information when Edit is clicked
if (isset($_GET["edit"])) {
    $serviceId = (int) $_GET["edit"];

    $editStmt = $pdo->prepare(
        "SELECT * FROM services WHERE service_id = ?"
    );
    $editStmt->execute([$serviceId]);

    $editService = $editStmt->fetch(PDO::FETCH_ASSOC);

    if (!$editService) {
        $message = "Service not found.";
        $messageType = "error";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid CSRF token.");
    }
$action = $_POST["action"] ?? "create";

    if ($action === "update") {
        $serviceId = (int) ($_POST["service_id"] ?? 0);
        $artistId = (int) ($_POST["artist_id"] ?? 0);
        $serviceName = trim($_POST["service_name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = $_POST["price"] ?? "";

        if (
            $serviceId <= 0 ||
            $artistId <= 0 ||
            $serviceName === "" ||
            !is_numeric($price) ||
            (float)$price <= 0
        ) {
            $message = "Please enter valid service information.";
            $messageType = "error";
        } else {
            $checkArtist = $pdo->prepare(
                "SELECT artist_id FROM artists WHERE artist_id = ?"
            );
            $checkArtist->execute([$artistId]);

            if (!$checkArtist->fetch()) {
                $message = "Selected artist does not exist.";
                $messageType = "error";
            } else {
                $updateStmt = $pdo->prepare(
                    "UPDATE services
                     SET artist_id = ?, service_name = ?,
                         description = ?, price = ?
                     WHERE service_id = ?"
                );

                $updateStmt->execute([
                    $artistId,
                    $serviceName,
                    $description,
                    $price,
                    $serviceId
                ]);

                header("Location: services.php?updated=1");
                exit;
            }
        }
    }
    $artistId = (int) ($_POST["artist_id"] ?? 0);
    $serviceName = trim($_POST["service_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";

    if (
        $artistId <= 0 ||
        $serviceName === "" ||
        !is_numeric($price) ||
        (float)$price <= 0
    ) {
        $message = "Please enter valid service information.";
        $messageType = "error";

    } else {

        try {
            // Check whether the selected artist exists
            $checkArtist = $pdo->prepare(
                "SELECT artist_id FROM artists WHERE artist_id = ?"
            );
            $checkArtist->execute([$artistId]);

            if (!$checkArtist->fetch()) {
                throw new Exception("Selected artist does not exist.");
            }

            // Create a new service
            $sql = "INSERT INTO services
                    (artist_id, service_name, description, price)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $artistId,
                $serviceName,
                $description,
                $price
            ]);

            $message = "Service added successfully!";
            $messageType = "success";

        } catch (PDOException $e) {
            $message = "Failed to add service. Please try again.";
            $messageType = "error";

        } catch (Exception $e) {
            $message = $e->getMessage();
            $messageType = "error";
        }
    }
}

// Get all artists for the dropdown
$artistStmt = $pdo->query(
    "SELECT artist_id, business_name FROM artists ORDER BY business_name"
);
$artists = $artistStmt->fetchAll(PDO::FETCH_ASSOC);

// Read all services
$sql = "SELECT
            s.service_id,
            s.service_name,
            s.description,
            s.price,
            a.business_name
        FROM services s
        INNER JOIN artists a ON s.artist_id = a.artist_id
        ORDER BY s.service_id DESC";

$stmt = $pdo->query($sql);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Services | Bridal Beauty</title>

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
            <h2>Services Management</h2>
            <p>Add and view makeup services.</p>
        </div>
    </section>

    <section class="content-section">
        <div class="container">

         <h2>
    <?php echo $editService ? "Edit Service" : "Add New Service"; ?>
</h2>

            <?php if ($message !== ""): ?>
                <p role="status">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>
<?php if (isset($_GET["updated"])): ?>
    <p role="status">Service updated successfully!</p>
<?php endif; ?>
          
<form method="POST" action="">

    <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

    <input type="hidden" name="action"
        value="<?php echo $editService ? "update" : "create"; ?>">

    <?php if ($editService): ?>
        <input type="hidden" name="service_id"
            value="<?php echo (int)$editService["service_id"]; ?>">
    <?php endif; ?>

    <label for="artist_id">Select Artist</label>
    <select id="artist_id" name="artist_id" required>
        <option value="">Choose an artist</option>

        <?php foreach ($artists as $artist): ?>
            <option value="<?php echo (int)$artist["artist_id"]; ?>"
                <?php echo ($editService && $editService["artist_id"] == $artist["artist_id"]) ? "selected" : ""; ?>>
                <?php echo htmlspecialchars($artist["business_name"], ENT_QUOTES, "UTF-8"); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="service_name">Service Name</label>
    <input type="text" id="service_name" name="service_name"
        maxlength="100"
        value="<?php echo htmlspecialchars($editService["service_name"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
        required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?php
        echo htmlspecialchars($editService["description"] ?? "", ENT_QUOTES, "UTF-8");
    ?></textarea>

    <label for="price">Price (RWF)</label>

<input
    type="number"
    id="price"
    name="price"
    min="1"
    step="0.01"
    value="<?php echo $editService ? htmlspecialchars((string)$editService['price'], ENT_QUOTES, 'UTF-8') : ''; ?>"
    required
>

    <button type="submit">
        <?php echo $editService ? "Update Service" : "Add Service"; ?>
    </button>

    <?php if ($editService): ?>
        <a href="services.php">Cancel</a>
    <?php endif; ?>

</form>


            <hr>

            <h2>Available Services</h2>

            <p>
                Total Services:
                <?php echo count($services); ?>
            </p>

            <div style="overflow-x:auto;">

                <table border="1" cellpadding="10"
                       cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Artist</th>
                            <th>Service Name</th>
                            <th>Description</th>
<th>Price (RWF)</th>
<th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                       <?php foreach ($services as $service): ?>
    <tr>
        <td><?php echo (int)$service["service_id"]; ?></td>

        <td>
            <?php echo htmlspecialchars($service["business_name"], ENT_QUOTES, "UTF-8"); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($service["service_name"], ENT_QUOTES, "UTF-8"); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($service["description"] ?? "", ENT_QUOTES, "UTF-8"); ?>
        </td>

        <td>
            <?php echo number_format((float)$service["price"], 2); ?>
        </td>

        <td>
            <a href="services.php?edit=<?php echo (int)$service["service_id"]; ?>">
                Edit
            </a>
        </td>
    </tr>
<?php endforeach; ?>

                        <?php if (count($services) === 0): ?>
                            
                              <tr><td colspan="6">No services found.</td></tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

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