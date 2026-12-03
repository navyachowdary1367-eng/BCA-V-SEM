
<?php
session_start();
include "db.php";

$message = "";
$reset_link = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            $user_id = (int) $user["id"];

            // Generate a secure random token.
            $token = bin2hex(random_bytes(32));
            $token_hash = hash("sha256", $token);

            // The token expires in 15 minutes.
            $expires_at = date(
                "Y-m-d H:i:s",
                time() + 900
            );

            // Remove older unused reset tokens for this user.
            $delete = $conn->prepare(
                "DELETE FROM password_resets
                 WHERE user_id = ? AND used = 0"
            );
            $delete->bind_param("i", $user_id);
            $delete->execute();

            $insert = $conn->prepare(
                "INSERT INTO password_resets
                 (user_id, token_hash, expires_at)
                 VALUES (?, ?, ?)"
            );
            $insert->bind_param(
                "iss",
                $user_id,
                $token_hash,
                $expires_at
            );

            if ($insert->execute()) {
                $reset_link =
                    "http://localhost/Kisanconnect/reset_password.php?token="
                    . urlencode($token);

                $message =
                    "Reset link created. It expires in 15 minutes.";
            } else {
                $message = "Unable to create a reset link. Please try again.";
            }
        } else {
            $message =
                "No account was found with that email address.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - KisanConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Forgot Password?</h2>
    <p>Enter your registered email address.</p>

    
<?php if ($message != "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<?php if ($reset_link != "") { ?>
    <p>
        <a href="<?php echo htmlspecialchars($reset_link, ENT_QUOTES, 'UTF-8'); ?>">
            Reset My Password
        </a>
    </p>
<?php } ?>


    <form method="POST" action="forgot_password.php">
        <div class="form-group">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                placeholder="Enter your registered email"
                required
            >
        </div>

        <button type="submit" class="login-btn">
            Continue
        </button>
    </form>

    <p>
        <a href="login.php">Back to Login</a>
    </p>
</div>

</body>
</html>
