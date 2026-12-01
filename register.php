<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/config/csrf.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Invalid CSRF token. Please refresh the page and try again.");
}

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($full_name) || empty($email) || empty($password)) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            $sql = "INSERT INTO users
                    (full_name, email, password, role)
                    VALUES (:full_name, :email, :password, :role)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":full_name" => $full_name,
                ":email" => $email,
                ":password" => $hashed_password,
                ":role" => "bride"
            ]);

            $message = "Registration successful!";

        } catch (PDOException $e) {

            if ($e->getCode() == "23000") {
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
    <link rel="stylesheet" href="css/style.css">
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
                 <li><a href="index.html">Home</a></li>
        <li><a href="pages/about.html">About</a></li>
        <li><a href="pages/artists.html">Artists</a></li>
        <li><a href="pages/services.html">Services</a></li>
        <li><a href="pages/bookings.php">Bookings</a></li>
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

</body>
</html>