
<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Admin") {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Update complaint status
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    $new_status = $_POST['status'] ?? "";

    $allowed_statuses = ["Open", "In Progress", "Resolved", "Rejected"];

    if ($complaint_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        $stmt = $conn->prepare(
            "UPDATE complaints SET status = ? WHERE id = ?"
        );

        if ($stmt) {
            $stmt->bind_param("si", $new_status, $complaint_id);

            if ($stmt->execute() && $stmt->affected_rows >= 0) {
                $success = "Complaint status updated successfully.";
            } else {
                $error = "Unable to update the complaint status.";
            }

            $stmt->close();
        } else {
            $error = "Unable to process the status update.";
        }
    } else {
        $error = "Invalid complaint details.";
    }
}

// Fetch complaints and user details
$sql = "
    SELECT
        c.id,
        c.user_id,
        c.subject,
        c.description,
        c.status,
        c.created_at,
        u.full_name,
        u.email,
        u.user_type
    FROM complaints c
    LEFT JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Complaints - KisanConnect</title>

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
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #1b5e20;
        }

        .back {
            display: inline-block;
            padding: 10px 16px;
            margin-bottom: 15px;
            background: #1b5e20;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .complaint-card {
            background: white;
            padding: 22px;
            margin: 20px 0;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
            overflow-wrap: anywhere;
        }

        .details {
            line-height: 1.9;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            background: #e8f5e9;
            color: #1b5e20;
        }

        .message {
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

        select, button {
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        select {
            border: 1px solid #bbb;
            background: white;
        }

        button {
            border: none;
            background: #1b5e20;
            color: white;
            cursor: pointer;
            margin-left: 6px;
        }

        button:hover {
            background: #2e7d32;
        }

        .empty {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        @media (max-width: 600px) {
            body {
                padding: 14px;
            }

            .complaint-card {
                padding: 16px;
            }

            select, button {
                margin: 5px 0;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="admin_dashboard.php">
        ← Back to Admin Dashboard
    </a>

    <h1>Manage User Complaints</h1>
    <p>Review complaints submitted by farmers and buyers, and update their status.</p>

    <?php if ($success !== ""): ?>
        <p class="message"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($complaint = $result->fetch_assoc()): ?>

            <div class="complaint-card">

                <h2>
                    Complaint #<?php echo (int)$complaint['id']; ?>:
                    <?php echo htmlspecialchars($complaint['subject']); ?>
                </h2>

                <div class="details">
                    <strong>Submitted by:</strong>
                    <?php echo htmlspecialchars($complaint['full_name'] ?? 'Unknown User'); ?>
                    <br>

                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($complaint['email'] ?? 'Unavailable'); ?>
                    <br>

                    <strong>Account Type:</strong>
                    <?php echo htmlspecialchars($complaint['user_type'] ?? 'Unknown'); ?>
                    <br>

                    <strong>Date:</strong>
                    <?php echo htmlspecialchars($complaint['created_at']); ?>
                    <br>

                    <strong>Current Status:</strong>
                    <span class="status">
                        <?php echo htmlspecialchars($complaint['status']); ?>
                    </span>
                </div>

                <h3>Complaint Description</h3>

                <p>
                    <?php
                    echo nl2br(
                        htmlspecialchars($complaint['description'])
                    );
                    ?>
                </p>

                <form method="POST" action="admin_complaints.php">
                    <input
                        type="hidden"
                        name="complaint_id"
                        value="<?php echo (int)$complaint['id']; ?>"
                    >

                    <label for="status_<?php echo (int)$complaint['id']; ?>">
                        Update Status:
                    </label>

                    <select
                        id="status_<?php echo (int)$complaint['id']; ?>"
                        name="status"
                        required
                    >
                        <?php
                        $statuses = ["Open", "In Progress", "Resolved", "Rejected"];
                        foreach ($statuses as $status):
                        ?>
                            <option
                                value="<?php echo $status; ?>"
                                <?php echo ($complaint['status'] === $status) ? 'selected' : ''; ?>
                            >
                                <?php echo $status; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Update Status</button>
                </form>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="empty">No complaints have been submitted yet.</p>

    <?php endif; ?>

</div>
</body>
</html>
