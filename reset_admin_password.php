<?php
require_once __DIR__ . "/config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $newPassword = $_POST["new_password"] ?? "";

    if (strlen($newPassword) < 8) {

        $message = "Password must contain at least 8 characters.";

    } else {

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE users
                SET password = ?
                WHERE email = ? AND role = 'admin'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hashedPassword, "artist@gmail.com"]);

        if ($stmt->rowCount() > 0) {
            $message = "Admin password changed successfully!";
        } else {
            $message = "Admin account was not found or password is unchanged.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Admin Password</title>
</head>
<body>

    <h2>Reset Admin Password</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <label>Enter New Password:</label><br><br>

        <input
            type="password"
            name="new_password"
            minlength="8"
            required
        >

        <br><br>

        <button type="submit">Change Password</button>
    </form>

</body>
</html>