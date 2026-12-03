<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['request_id'])) {
    header("Location: farmer_dashboard.php");
    exit();
}

$request_id = intval($_GET['request_id']);
$user_id = $_SESSION['user_id'];

/* Get request details */
$request_sql = "
    SELECT
        br.id,
        br.buyer_id,
        p.farmer_id,
        p.crop_name,
        u.full_name AS buyer_name
    FROM buyer_requests br
    JOIN products p ON br.product_id = p.id
    JOIN users u ON br.buyer_id = u.id
    WHERE br.id = ?
";

$request_stmt = $conn->prepare($request_sql);
$request_stmt->bind_param("i", $request_id);
$request_stmt->execute();

$request_result = $request_stmt->get_result();
$request = $request_result->fetch_assoc();

if (!$request) {
    die("Purchase request not found.");
}

/* Check whether user belongs to this request */
if (
    $user_id != $request['buyer_id'] &&
    $user_id != $request['farmer_id']
) {
    die("You are not authorized to view this conversation.");
}

$farmer_id = $request['farmer_id'];
$buyer_id = $request['buyer_id'];

/* Send message */


/* Get conversation */
$message_sql = "
    SELECT
        m.message,
        m.sender_id,
        m.created_at,
        u.full_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.request_id = ?
    ORDER BY m.created_at ASC
";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $message = trim($_POST['message']);

    if ($message != "") {

        $receiver_id = ($user_id == $farmer_id)
            ? $buyer_id
            : $farmer_id;

        // Prevent accidental duplicate message
        $check_sql = "
            SELECT id
            FROM messages
            WHERE request_id = ?
            AND sender_id = ?
            AND receiver_id = ?
            AND message = ?
            ORDER BY id DESC
            LIMIT 1
        ";

        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param(
            "iiis",
            $request_id,
            $user_id,
            $receiver_id,
            $message
        );

        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows == 0) {

            $insert_sql = "
                INSERT INTO messages
                (request_id, sender_id, receiver_id, message)
                VALUES (?, ?, ?, ?)
            ";

            $insert_stmt = $conn->prepare($insert_sql);

            $insert_stmt->bind_param(
                "iiis",
                $request_id,
                $user_id,
                $receiver_id,
                $message
            );

            $insert_stmt->execute();
        }
    }

    header("Location: chat.php?request_id=" . $request_id);
    exit();
}
$message_stmt = $conn->prepare($message_sql);
$message_stmt->bind_param("i", $request_id);
$message_stmt->execute();

$message_result = $message_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Discuss Product - KisanConnect</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f8f4;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
        }

        .header {
            background: #2e7d32;
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .header h2 {
            margin: 0;
        }

        .chat-box {
            background: white;
            min-height: 400px;
            padding: 20px;
            border: 1px solid #ddd;
        }

        .message {
            margin-bottom: 15px;
            padding: 12px 15px;
            border-radius: 10px;
            background: #f1f1f1;
        }

        .my-message {
            background: #e8f5e9;
        }

        .message strong {
            display: block;
            margin-bottom: 5px;
            color: #2e7d32;
        }

        .message small {
            color: #777;
        }

        .message-form {
            background: white;
            padding: 20px;
            border-radius: 0 0 12px 12px;
            border-top: 1px solid #ddd;
        }

        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            resize: vertical;
            min-height: 80px;
        }

        button {
            margin-top: 10px;
            background: #2e7d32;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1b5e20;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #2e7d32;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>💬 Discuss Product</h2>
        <p>🌾 <?php echo htmlspecialchars($request['crop_name']); ?></p>
        <p>Buyer: <?php echo htmlspecialchars($request['buyer_name']); ?></p>
    </div>

    <div class="chat-box">

        <?php if ($message_result->num_rows > 0): ?>

            <?php while ($msg = $message_result->fetch_assoc()): ?>

                <div class="message <?php echo ($msg['sender_id'] == $user_id) ? 'my-message' : ''; ?>">

                    <strong>
                        <?php echo htmlspecialchars($msg['full_name']); ?>
                    </strong>

                    <div>
                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                    </div>

                    <small>
                        <?php echo $msg['created_at']; ?>
                    </small>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No messages yet. Start the discussion about price, quantity or delivery.</p>

        <?php endif; ?>

    </div>

    <div class="message-form">

        <form method="POST">

            <textarea
                name="message"
                placeholder="Discuss price, quantity, delivery or other product details..."
                required>
            </textarea>

            <button type="submit">Send Message</button>

        </form>

    </div>

    <a href="buyer_requests.php" class="back">
        ← Back to Buyer Requests
    </a>

</div>

</body>
</html>