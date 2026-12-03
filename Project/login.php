<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $user_type = $_POST["user_type"];

    $stmt = $conn->prepare(
        "SELECT id, full_name, password, user_type FROM users WHERE email = ? AND user_type = ?"
    );

    $stmt->bind_param("ss", $email, $user_type);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_start();

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["user_type"] = $user["user_type"];

            if ($user["user_type"] == "Farmer") {
                header("Location: farmer_dashboard.php");
                exit();
            }

            if ($user["user_type"] == "Buyer") {
                header("Location: buyer_dashboard.php");
                exit();
            }

            if ($user["user_type"] == "Admin") {
                header("Location: admin_dashboard.php");
                exit();
            }

        } else {
            $message = "Incorrect password.";
        }

    } else {
        $message = "Account not found. Please check your details.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KisanConnect</title>

    <link rel="stylesheet" href="style.css">

    <style>
        
.login-page {
    min-height: 90vh;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    padding: 50px 20px;
    box-sizing: border-box;
    background: #f4f8f4;
    text-align: left;
}

.login-page .login-box {
    display: block;
    width: 420px;
    max-width: 100%;
    flex: 0 1 420px;
    box-sizing: border-box;
    margin: 0 auto;
}

.login-page .form-group {
    display: block;
    width: 100%;
    margin-bottom: 18px;
}

.login-page .form-group label {
    display: block;
    margin-bottom: 7px;
}

.login-page .form-group input,
.login-page .form-group select {
    display: block;
    width: 100%;
    box-sizing: border-box;
}


        
        

        .login-box {
            width: 420px;
            max-width: 100%;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        .login-logo {
            text-align: center;
            color: #1B5E20;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-title {
            text-align: center;
            color: #263238;
            margin-bottom: 8px;
        }

        .login-subtitle {
            text-align: center;
            color: #78909C;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
    display: block !important;
    width: 100% !important;
    text-align: left !important;
    margin: 0 0 7px 0 !important;
    font-weight: bold;
    color: #37474F;
    float: none !important;
    position: static !important;
}

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2E7D32;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 70px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 12px;
            border: none;
            background: transparent;
            color: #2E7D32;
            cursor: pointer;
            font-weight: bold;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0 22px;
            font-size: 14px;
        }

        .login-options a {
            color: #2E7D32;
            text-decoration: none;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #2E7D32;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-button:hover {
            background: #1B5E20;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 18px;
            text-align: center;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            color: #607D8B;
        }

        .register-link a {
            color: #2E7D32;
            font-weight: bold;
            text-decoration: none;
        }

        .security-badge {
            text-align: center;
            margin-top: 22px;
            color: #607D8B;
            font-si/* RESTORE ORIGINAL LOGIN FORM LAYOUT */

body .login-page .login-box {
    all: initial;
    display: block !important;
    width: 420px !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    padding: 40px !important;
    margin: 0 auto !important;
    background: #ffffff !important;
    border-radius: 18px !important;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08) !important;
    font-family: Arial, sans-serif !important;
}

body .login-page .form-group {
    display: block !important;
    width: 100% !important;
    margin-bottom: 18px !important;
}

body .login-page .form-group label {
    display: block !important;
    text-align: left !important;
    margin-bottom: 7px !important;
}

body .login-page .form-group input,
body .login-page .form-group select {
    display: block !important;
    width: 100% !important;
    box-sizing: border-box !important;
    padding: 13px !important;
    margin: 0 !important;
}

body .login-page .password-box {
    display: block !important;
    position: relative !important;
    width: 100% !important;
}

body .login-page .password-box input {
    padding-right: 70px !important;
}

body .login-page .login-options {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
}

body .login-page .login-button {
    display: block !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

@media (max-width: 480px) {
    body .login-page .login-box {
        padding: 25px !important;
    }
}ze: 13px;
        }



    </style>

</head>

<body>

<header class="navbar">

    <div class="logo">
        🌱 KisanConnect
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#services">Services</a>
        <a href="marketplace.php">Marketplace</a>
        <a href="index.php#contact">Contact</a>
    </nav>

    <a href="login.php" class="login-btn">Login</a>

</header>


<section class="login-page">

    <div class="login-box">

        <div class="login-logo">
            🌱 KisanConnect
        </div>

        <h2 class="login-title">
            Welcome Back
        </h2>

        <p class="login-subtitle">
            Login to continue to your account
        </p>


        <?php if ($message != "") { ?>

            <div class="error-message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <form method="POST" action="login.php">

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>


            <div class="form-group">

                <label>Login As</label>

                <select name="user_type" required>

                    <option value="">Select account type</option>

                    <option value="Farmer">
                        Farmer
                    </option>

                    <option value="Buyer">
                        Buyer
                    </option>

                    <option value="Admin">
                        Admin
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>Password</label>

                <div class="password-box">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                    >
                        Show
                    </button>

                </div>

            </div>


            <div class="login-options">

                <label>
                    <input type="checkbox" name="remember">
                    Remember Me
                </label>

                
<a href="forgot_password.php">
    Forgot Password?
</a>


            </div>


            <button type="submit" class="login-button">
                Login
            </button>

        </form>


        <div class="register-link">

            Don't have an account?

            <a href="register.php">
                Create Account
            </a>

        </div>


        <div class="security-badge">
            🔒 Secure KisanConnect Login
        </div>

    </div>

</section>


<script>

function togglePassword() {

    const password = document.getElementById("password");
    const button = document.querySelector(".show-password");

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "Hide";

    } else {

        password.type = "password";
        button.textContent = "Show";

    }

}

</script>

</body>

</html>