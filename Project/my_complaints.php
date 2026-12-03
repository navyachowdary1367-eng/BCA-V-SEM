
<?php
session_start();
include "db.php";

if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['user_type'] ?? '', ['Farmer', 'Buyer'], true)
) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST['subject'] ?? "");
    $description = trim($_POST['description'] ?? "");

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
                header("Location: my_complaints.php?submitted=1");
                exit();
            }

            $error = "Unable to submit your complaint. Please try again.";
            $stmt->close();
        } else {
            $error = "Unable to process your complaint.";
        }
    }
}

if (isset($_GET['submitted'])) {
    $message = "Complaint submitted successfully!";
}

$stmt = $conn->prepare(
    "SELECT id, subject, description, status, created_at
     FROM complaints
     WHERE user_id = ?
     ORDER BY created_at DESC, id DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$complaints = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints - KisanConnect</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f3f8f2;
            color: #263328;
        }

        .container {
            max-width: 850px;
            margin: 25px auto;
        }

        .panel, .complaint {
            background: white;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        h1, h2 { color: #1b5e20; }

        label {
            display: block;
            font-weight: bold;
            margin: 15px 0 7px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd8cb;
            border-radius: 7px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button, .back {
            display: inline-block;
            padding: 12px 18px;
            margin-top: 15px;
            border: none;
            border-radius: 7px;
            background: #1b5e20;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .message {
            padding: 12px;
            background: #e8f5e9;
            color: #1b5e20;
            border-radius: 7px;
        }

        .error {
            padding: 12px;
            background: #ffebee;
            color: #b71c1c;
            border-radius: 7px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            background: #e8f5e9;
            color: #1b5e20;
            border-radius: 15px;
            font-weight: bold;
        }

        .date { color: #666; font-size: 13px; }

        @media (max-width: 600px) {
            body { padding: 12px; }
            .panel, .complaint { padding: 16px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back"
       href="<?php echo $_SESSION['user_type'] === 'Farmer'
           ? 'farmer_dashboard.php' : 'buyer_dashboard.php'; ?>">
        ← Back to Dashboard
    </a>

    <h1>📩 My Complaint Box</h1>
    <p>Submit an issue and check the latest status of your complaints.</p>

    <div class="panel">
        <h2>Submit a Complaint</h2>

        <?php if ($message !== ""): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="my_complaints.php">
            <label for="subject">Complaint Subject</label>
            <input type="text" id="subject" name="subject"
                   maxlength="150" required
                   placeholder="Enter your issue">

            <label for="description">Describe Your Issue</label>
            <textarea id="description" name="description"
                      required placeholder="Explain the problem..."></textarea>

            <button type="submit">Submit Complaint</button>
        </form>
    </div>

    <h2>My Previous Complaints</h2>

    <?php if ($complaints->num_rows > 0): ?>

        <?php while ($complaint = $complaints->fetch_assoc()): ?>
            <div class="complaint">
                <h3>
                    #<?php echo (int)$complaint['id']; ?> —
                    <?php echo htmlspecialchars($complaint['subject']); ?>
                </h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($complaint['description'])); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status">
                        <?php echo htmlspecialchars($complaint['status']); ?>
                    </span>
                </p>

                <p class="date">
                    Submitted: <?php echo htmlspecialchars($complaint['created_at']); ?>
                </p>
            </div>
        <?php endwhile; ?>

    <?php else: ?>
        <div class="complaint">
            You have not submitted any complaints yet.
        </div>
    <?php endif; ?>

    <?php $stmt->close(); ?>

</div>
</body>
</html>
