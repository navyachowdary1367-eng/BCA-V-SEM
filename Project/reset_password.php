
<?php
session_start();
include "db.php";

$message = "";
$success = false;

$token = $_GET["token"] ?? $_POST["token"] ?? "";
$token_hash = "";

if (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token)) {
    $token_hash = hash("sha256", $token);
} else {
    $message = "Invalid reset link. Please request a new one.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $token_hash !== "") {
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id, user_id FROM password_resets
             WHERE token_hash = ?
             AND used = 0
             AND expires_at > NOW()
             LIMIT 1"
        );
        $stmt->bind_param("s", $token_hash);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($reset = $result->fetch_assoc()) {
            $user_id = (int) $reset["user_id"];
            $reset_id = (int) $reset["id"];
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $conn->begin_transaction();

            try {
                $update_user = $conn->prepare(
                    "UPDATE users SET password = ? WHERE id = ?"
                );
                $update_user->bind_param(
                    "si",
                    $password_hash,
                    $user_id
                );
                $update_user->execute();

                if ($update_user->affected_rows !== 1) {
                    throw new Exception("Password update failed.");
                }

                $update_token = $conn->prepare(
                    "UPDATE password_resets
                     SET used = 1
                     WHERE id = ? AND used = 0"
                );
                $update_token->bind_param("i", $reset_id);
                $update_token->execute();

                if ($update_token->affected_rows !== 1) {
                    throw new Exception("Reset link has already been used.");
                }

                $conn->commit();
                $success = true;
                $message = "Password changed successfully. You can now log in.";
            } catch (Throwable $e) {
                $conn->rollback();
                $message = "Unable to reset the password. Please request a new link.";
            }
        } else {
            $message = "This reset link is invalid, expired, or already used.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - KisanConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Reset Password</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if (!$success && $token_hash !== "") { ?>
        <form method="POST" action="reset_password.php">
            <input type="hidden" name="token"
                   value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password"
                       minlength="8" required autocomplete="new-password">
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password"
                       minlength="8" required autocomplete="new-password">
            </div>

            <button type="submit" class="login-btn">
                Update Password
            </button>
        </form>
    <?php } ?>

    <p><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>
