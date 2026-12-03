<?php

include "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $user_type = $_POST["user_type"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } elseif (!in_array($user_type, ["Farmer", "Buyer"])) {

        $message = "Please select Farmer or Buyer.";
        $message_type = "error";

    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "This email is already registered.";
            $message_type = "error";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, phone, user_type, password)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $full_name,
                $email,
                $phone,
                $user_type,
                $hashed_password
            );

            if ($stmt->execute()) {

                $message = "Registration successful! You can now login.";
                $message_type = "success";

            } else {

                $message = "Registration failed. Please try again.";
                $message_type = "error";
            }

            $stmt->close();
        }

        $check->close();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Create Account - KisanConnect</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f3;
    color: #263238;
}

/* Main container */

.register-page {
    width: 100%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    padding: 45px 20px;
}

/* Registration box */

.register-box {
    width: 100%;
    max-width: 560px;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.10);
}

/* Heading */

.logo {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #1b5e20;
    margin-bottom: 8px;
}

.title {
    text-align: center;
    font-size: 25px;
    margin: 0;
    color: #263238;
}

.subtitle {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin: 10px 0 30px;
}

/* Messages */

.success,
.error {
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
}

.success {
    background: #e8f5e9;
    color: #1b5e20;
    border: 1px solid #a5d6a7;
}

.error {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

/* Form */

.form-group {
    width: 100%;
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    display: block;
    width: 100%;
    height: 46px;
    padding: 0 14px;
    border: 1px solid #d0d7d1;
    border-radius: 7px;
    background: white;
    font-size: 14px;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #2e7d32;
}

/* KYC */

.kyc-box {
    margin: 5px 0 22px;
    padding: 16px;
    background: #f5faf5;
    border: 1px solid #d6e8d7;
    border-left: 4px solid #43a047;
    border-radius: 7px;
}

.kyc-title {
    font-weight: bold;
    color: #1b5e20;
    margin-bottom: 6px;
}

.kyc-text {
    font-size: 13px;
    line-height: 1.5;
    color: #666;
    margin: 0;
}

/* Button */

.create-button {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 7px;
    background: #2e7d32;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.create-button:hover {
    background: #1b5e20;
}

/* Bottom links */

.login-text {
    text-align: center;
    margin-top: 23px;
    font-size: 14px;
    color: #666;
}

.login-text a {
    color: #2e7d32;
    font-weight: bold;
    text-decoration: none;
}

.home-link {
    text-align: center;
    margin-top: 15px;
}

.home-link a {
    color: #555;
    text-decoration: none;
    font-size: 13px;
}

/* Mobile */

@media (max-width: 600px) {

    .register-box {
        padding: 28px 20px;
    }

    .logo {
        font-size: 24px;
    }

    .title {
        font-size: 22px;
    }
}

</style>

</head>

<body>

<div class="register-page">

    <div class="register-box">

        <div class="logo">
            🌾 KisanConnect
        </div>

        <h1 class="title">
            Create Your Account
        </h1>

        <p class="subtitle">
            Join KisanConnect and connect directly with farmers and buyers.
        </p>


        <?php if ($message != "") { ?>

            <div class="<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <form method="POST" action="register.php">


            <!-- Full Name -->

            <div class="form-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                >

            </div>


            <!-- Email -->

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                >

            </div>


            <!-- Mobile -->

            <div class="form-group">

                <label>Mobile Number</label>

                <input
                    type="tel"
                    name="phone"
                    placeholder="Enter your mobile number"
                    required
                >

            </div>


            <!-- Account Type -->

            <div class="form-group">

                <label>Account Type</label>

                <select name="user_type" required>

                    <option value="">
                        Select account type
                    </option>

                    <option value="Farmer">
                        Farmer
                    </option>

                    <option value="Buyer">
                        Buyer
                    </option>

                </select>

            </div>


            <!-- State -->

            <div class="form-group">

                <label>State</label>

                <select required>

                    <option value="Karnataka">
                        Karnataka
                    </option>

                </select>

            </div>


            <!-- District -->

            <div class="form-group">

                <label>District</label>

                <select required>

                    <option value="">
                        Select your district
                    </option>

                    <option>Raichur</option>
                    <option>Koppal</option>
                    <option>Ballari</option>
                    <option>Vijayanagara</option>
                    <option>Dharwad</option>
                    <option>Belagavi</option>
                    <option>Bagalkot</option>
                    <option>Gadag</option>
                    <option>Haveri</option>
                    <option>Other</option>

                </select>

            </div>


            <!-- KYC -->

            <div class="kyc-box">

                <div class="kyc-title">
                    ✓ KYC Verification
                </div>

                <p class="kyc-text">
                    KYC verification is demonstrated using sample
                    data for this academic project. Please do not
                    enter real Aadhaar details.
                </p>

            </div>


            <!-- Password -->

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

            </div>


            <!-- Confirm Password -->

            <div class="form-group">

                <label>Confirm Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                >

            </div>


            <!-- Button -->

            <button
                type="submit"
                class="create-button"
            >
                Create Account
            </button>


        </form>


        <div class="login-text">

            Already have an account?

            <a href="login.php">
                Login here
            </a>

        </div>


        <div class="home-link">

            <a href="index.php">
                ← Back to Home
            </a>

        </div>

    </div>

</div>

</body>

</html>