<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Invalid CSRF token. Please refresh the page and try again.");
}

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $accountType = $_POST["account_type"] ?? "bride";
    $businessName = trim($_POST["business_name"] ?? "");

    if (empty($full_name) || empty($email) || empty($password)) {

        $message = "All fields are required.";

    } elseif (!in_array($accountType, ["bride", "artist"], true)) {

        $message = "Please choose a valid account type.";

    } elseif ($accountType === "artist" && $businessName === "") {

        $message = "Business name is required for artist accounts.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $userCreated = false;

        try {

            $pdo->beginTransaction();

            $sql = "INSERT INTO users
                    (full_name, email, password, role)
                    VALUES (:full_name, :email, :password, :role)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":full_name" => $full_name,
                ":email" => $email,
                ":password" => $hashed_password,
                ":role" => $accountType
            ]);
            $userId = (int) $pdo->lastInsertId();
            $userCreated = true;

            if ($accountType === "artist") {
                $artistStmt = $pdo->prepare(
                    "INSERT INTO artists (user_id, business_name) VALUES (?, ?)"
                );
                $artistStmt->execute([$userId, $businessName]);
            }

            $pdo->commit();

            session_regenerate_id(true);
            $_SESSION["user_id"] = $userId;
            $_SESSION["full_name"] = $full_name;
            $_SESSION["email"] = $email;
            $_SESSION["role"] = $accountType;

            if ($accountType === "artist") {
                header("Location: ../artist/bookings.php");
            } else {
                header("Location: ../pages/bookings.php");
            }
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if (!$userCreated && $e->getCode() == "23000") {
                $message = "This email is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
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
    <meta name="description" content="Bridal Beauty Registration">
    <title>Register | Bridal Beauty</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Bridal Beauty</h1>
            <p class="tagline">Your Beauty, Our Passion</p>
        </div>

        <nav class="main-nav">
            <ul>
                 <li><a href="../index.html">Home</a></li>
        <li><a href="../pages/about.html">About</a></li>
        <li><a href="../pages/artists.html">Artists</a></li>
        <li><a href="../pages/services.html">Services</a></li>
        <li><a href="../pages/bookings.php">Bookings</a></li>
        <li><a href="register.php" class="active">Register</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <section class="register-section">
        <form id="register-form" method="POST" action="">
            <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8'); ?>"
>

            <h2>Create Your Account</h2>

            <p id="register-message">
                <?php echo htmlspecialchars($message); ?>
            </p>

            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name"
                   name="full_name" required>

            <label for="email">Email:</label>
            <input type="email" id="email"
                   name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password"
                   name="password" required minlength="8">

            <label for="account_type">Account type:</label>
            <select id="account_type" name="account_type" required>
                <option value="bride">Bride / Customer</option>
                <option value="artist">Makeup Artist</option>
            </select>

            <div id="artist-business-field" hidden>
                <label for="business_name">Artist business name:</label>
                <input
                    type="text"
                    id="business_name"
                    name="business_name"
                    maxlength="100"
                >
            </div>

            <button type="submit">Register</button>

            <p>Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </form>
    </section>
</main>

<footer class="main-footer">
    <p>&copy; 2026 Bridal Beauty. All rights reserved.</p>
</footer>

<script>
    const accountType = document.getElementById("account_type");
    const artistBusinessField = document.getElementById("artist-business-field");
    const businessName = document.getElementById("business_name");

    function updateArtistBusinessField() {
        const isArtist = accountType.value === "artist";
        artistBusinessField.hidden = !isArtist;
        businessName.required = isArtist;
    }

    accountType.addEventListener("change", updateArtistBusinessField);
    updateArtistBusinessField();
</script>

</body>
</html>