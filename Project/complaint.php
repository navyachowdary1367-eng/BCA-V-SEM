
<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['user_type'] != "Farmer" &&
    $_SESSION['user_type'] != "Buyer") {
    echo "Only Farmer and Buyer accounts can submit complaints.";
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = trim($_POST['subject'] ?? "");
    $description = trim($_POST['description'] ?? "");
    $user_id = (int)$_SESSION['user_id'];

    if ($subject === "" || $description === "") {
        $error = "Please fill in all fields.";
    } elseif (strlen($subject) > 150) {
        $error = "Subject must be 150 characters or fewer.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO complaints (user_id, subject, description, status)
             VALUES (?, ?, ?, 'Open')"
        );

        if ($stmt) {
            $stmt->bind_param("iss", $user_id, $subject, $description);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: complaint.php?success=1");
                exit();
            } else {
                $error = "Unable to submit your complaint. Please try again.";
            }

            $stmt->close();
        } else {
            $error = "Unable to process your complaint right now.";
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == "1") {
    $message = "Your complaint has been submitted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Complaint - KisanConnect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f3f8f2;
            color: #263328;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 20px #00000012;
        }

        h1 {
            color: #1b5e20;
            margin-top: 0;
        }

        p {
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd8cb;
            border-radius: 7px;
            font-size: 15px;
            font-family: inherit;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        button {
            margin-top: 20px;
            padding: 13px 20px;
            width: 100%;
            border: none;
            border-radius: 7px;
            background: #1b5e20;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2e7d32;
        }

        .success {
            padding: 12px;
            border-radius: 7px;
            background: #e8f5e9;
            color: #1b5e20;
        }

        .error {
            padding: 12px;
            border-radius: 7px;
            background: #ffebee;
            color: #b71c1c;
        }

        .back {
            color: #1b5e20;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="javascript:history.back()">← Go Back</a>

    <h1>Submit a Complaint</h1>
    <p>Tell us about an issue you experienced with KisanConnect. Our administrator can review your complaint.</p>

    <?php if ($message !== ""): ?>
        <p class="success">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="complaint.php" id="complaintForm">
        <label for="subject">Complaint Subject</label>
        <input
            type="text"
            id="subject"
            name="subject"
            maxlength="150"
            placeholder="Example: Problem with purchase request"
            required
        >

        <label for="description">Describe Your Issue</label>
        <textarea
            id="description"
            name="description"
            placeholder="Explain the issue you experienced..."
            required
        ></textarea>

        <button type="submit">Submit Complaint</button>
    </form>

</div>
<script>
const form = document.getElementById("complaintForm");

form.addEventListener("submit", function () {
    const button = form.querySelector('button[type="submit"]');

    if (form.dataset.submitted === "true") {
        return;
    }

    form.dataset.submitted = "true";
    button.disabled = true;
    button.textContent = "Submitting...";
});
</script>
</body>
</html>
