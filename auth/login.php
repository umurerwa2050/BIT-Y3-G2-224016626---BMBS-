<?php

session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$message = "";
$loggedInName = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCSRFToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Invalid CSRF token. Please refresh the page and try again.");
}

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";

    } else {

        try {

            $sql = "SELECT user_id, full_name, email, password, role
                    FROM users
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":email" => $email
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                if ($user["role"] === "artist") {
                    header("Location: ../artist/bookings.php");
                } elseif ($user["role"] === "admin") {
                    header("Location: ../admin/bookings.php");
                } else {
                    header("Location: ../pages/bookings.php");
                }
                exit;

            } else {

                $message = "Invalid email or password.";

            }

        } catch (PDOException $e) {

            $message = "Login failed. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Bridal Beauty</title>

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
                <li><a href="../register.php">Register</a></li>
                <li><a href="login.php" class="active">Login</a></li>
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

            <h2>Login to Your Account</h2>

            <?php if (!empty($loggedInName)): ?>

                <p style="color: green; text-align: center;">
                    Login successful! Welcome,
                    <?php echo htmlspecialchars($loggedInName); ?>.
                </p>

               <p style="text-align: center;">
    <?php if ($_SESSION["role"] === "artist"): ?>
        <a href="../artist/bookings.php">Go to Artist Dashboard</a>
    <?php else: ?>
        <a href="../index.html">Go to Home</a>
    <?php endif; ?>
</p>

<p style="text-align: center;">
    <a href="../logout.php">Logout</a>
</p>

            <?php else: ?>

                <p id="register-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>

                <label for="email">Email:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                >

                <label for="password">Password:</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >

                <button type="submit">Login</button>

                <p>
                    Don't have an account?
                    <a href="../register.php">Register here</a>
                </p>

            <?php endif; ?>

        </form>

    </section>

</main>

<footer class="main-footer">
    <p>&copy; 2026 Bridal Beauty. All rights reserved.</p>
</footer>

</body>
</html>