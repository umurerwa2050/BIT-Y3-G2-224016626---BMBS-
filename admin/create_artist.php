<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid CSRF token.");
    }

    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($fullName === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8) {

        $message = "Please enter valid details. Password must have at least 8 characters.";
        $messageType = "error";

    } else {

        try {
            $pdo->beginTransaction();

            // Create the Artist user account
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password, role)
                 VALUES (?, ?, ?, 'artist')"
            );

            $stmt->execute([$fullName, $email, $hashedPassword]);

            $newUserId = (int) $pdo->lastInsertId();

            // Link the new Artist account to the existing Artist profile
            $stmt = $pdo->prepare(
                "UPDATE artists SET user_id = ?
                 WHERE artist_id = 1"
            );

            $stmt->execute([$newUserId]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception("Artist profile was not updated.");
            }

            $pdo->commit();

            $message = "Artist account created and linked successfully!";
            $messageType = "success";

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($e instanceof PDOException && $e->getCode() === "23000") {
                $message = "This email is already registered.";
            } else {
                $message = "Account creation failed. Check the Artist profile and try again.";
            }

            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Artist Account</title>
    <link rel="stylesheet" href="/Bridal_makeup_booking/Bridal_makeup_booking%20_system%20_V4/css/style.css?v=2">
</head>
<body>

<main class="register-section">

    <form method="POST" action="">
        <h2>Create Artist Account</h2>

        <?php if ($message !== ""): ?>
            <p role="status">
                <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php endif; ?>

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>"
        >

        <label for="full_name">Artist Full Name</label>
        <input type="text" id="full_name" name="full_name" required>

        <label for="email">Artist Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Temporary Password</label>
        <input type="password" id="password" name="password"
               minlength="8" required>

        <button type="submit">Create Artist Account</button>

        <p><a href="bookings.php">Back to Admin Dashboard</a></p>
    </form>

</main>

</body>
</html>