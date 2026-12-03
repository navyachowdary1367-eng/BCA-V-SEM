<?php
session_start();
include "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Farmer") {
        header("Location: login.php");
        exit();
    }

    $request_id = intval($_POST['request_id']);
    $new_status = $_POST['status'];

    if ($new_status == "Accepted" || $new_status == "Rejected" || $new_status == "In Transit") {

        $update_sql = "
    UPDATE buyer_requests br
    JOIN products p ON br.product_id = p.id
    SET br.status = ?
    WHERE br.id = ?
    AND p.farmer_id = ?
    AND (
        br.status = 'Pending'
        OR (br.status = 'Accepted' AND ? = 'In Transit')
    )
";

$update_stmt = $conn->prepare($update_sql);

$update_stmt->bind_param(
    "siis",
    $new_status,
    $request_id,
    $_SESSION['user_id'],
    $new_status
);

$update_stmt->execute();
    }

    header("Location: buyer_requests.php");
    exit();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Farmer") {
    header("Location: login.php");
    exit();
}

$farmer_id = $_SESSION['user_id'];

$request_sql = "
    SELECT
        buyer_requests.id,
        buyer_requests.quantity,
        buyer_requests.offered_price,
        buyer_requests.delivery_option,
        buyer_requests.message,
        buyer_requests.status,
        buyer_requests.created_at,
        products.crop_name,
        users.full_name AS buyer_name
    FROM buyer_requests
    JOIN products
        ON buyer_requests.product_id = products.id
    JOIN users
        ON buyer_requests.buyer_id = users.id
    WHERE products.farmer_id = ?
    ORDER BY buyer_requests.created_at DESC
";

$request_stmt = $conn->prepare($request_sql);
$request_stmt->bind_param("i", $farmer_id);
$request_stmt->execute();
$request_result = $request_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buyer Requests - KisanConnect</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
        }

        .header {
            background: #2e7d32;
            color: white;
            padding: 20px 30px;
        }

        .header h1 {
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
        }

        .back-btn {
            display: inline-block;
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .request-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 5px solid #2e7d32;
        }

        .request-card h2 {
            margin-top: 0;
            color: #2e7d32;
        }

        .row {
            margin: 10px 0;
            color: #444;
        }

        .row strong {
            color: #222;
        }

        .message {
            background: #f1f6f2;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .status {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 15px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 14px;
            color: #777;
        }
        .request-actions {
    display: flex;
    gap: 12px;
    margin-top: 18px;
}

.request-actions form {
    margin: 0;
}

.accept-btn,
.reject-btn {
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.accept-btn {
    background: #2e7d32;
    color: white;
}

.accept-btn:hover {
    background: #1b5e20;
    transform: translateY(-2px);
}

.reject-btn {
    background: #d32f2f;
    color: white;
}

.reject-btn:hover {
    background: #b71c1c;
    transform: translateY(-2px);
}

.accepted-message {
    margin-top: 15px;
    padding: 10px 15px;
    border-radius: 8px;
    background: #e8f5e9;
    color: #2e7d32;
    font-weight: bold;
}

.rejected-message {
    margin-top: 15px;
    padding: 10px 15px;
    border-radius: 8px;
    background: #ffebee;
    color: #c62828;
    font-weight: bold;
}
    </style>
</head>

<body>

<div class="header">
    <h1>📩 Buyer Requests</h1>
    <p>Purchase requests received for your products</p>
</div>

<div class="container">

    <a href="farmer_dashboard.php" class="back-btn">
        ← Back to Farmer Dashboard
    </a>

    <?php if ($request_result->num_rows > 0): ?>

        <?php while ($request = $request_result->fetch_assoc()): ?>

            <div class="request-card">

                <h2>New Purchase Request</h2>

                <div class="row">
                    <strong>Buyer:</strong>
                    <?php echo htmlspecialchars($request['buyer_name']); ?>
                </div>

                <div class="row">
                    <strong>Crop:</strong>
                    <?php echo htmlspecialchars($request['crop_name']); ?>
                </div>

                <div class="row">
                    <strong>Quantity:</strong>
                    <?php echo htmlspecialchars($request['quantity']); ?>
                </div>

                <div class="row">
                    <strong>Offered Price:</strong>
                    ₹<?php echo htmlspecialchars($request['offered_price']); ?>
                </div>

                <div class="row">
                    <strong>Delivery:</strong>
                    <?php echo htmlspecialchars($request['delivery_option']); ?>
                </div>

                <div class="message">
                    <strong>Message:</strong><br>
                    <?php echo htmlspecialchars($request['message']); ?>
                </div>

                <div class="status">
                    Status: <?php echo htmlspecialchars($request['status']); ?>
                </div>
                <?php if ($request['status'] == "Pending"): ?>

    <div class="request-actions">

        <form method="POST" action="buyer_requests.php">
            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
            <input type="hidden" name="status" value="Accepted">

            <button type="submit" class="accept-btn">
                ✓ Accept Request
            </button>
        </form>

        <form method="POST" action="buyer_requests.php">
            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
            <input type="hidden" name="status" value="Rejected">

            <button type="submit" class="reject-btn">
                ✕ Reject Request
            </button>
        </form>

    </div>
    <a href="chat.php?request_id=<?php echo $request['id']; ?>" class="discuss-btn">
    💬 Discuss with Buyer
</a>
    <?php elseif ($request['status'] == "Accepted"): ?>

    <div class="accepted-message">
        ✓ Request Accepted
    </div>
    <a href="chat.php?request_id=<?php echo $request['id']; ?>" class="discuss-btn">
    💬 Discuss with Buyer
</a>

    <form method="POST" action="buyer_requests.php" style="margin-top: 12px;">

        <input type="hidden" name="request_id"
               value="<?php echo $request['id']; ?>">

        <input type="hidden" name="status"
               value="In Transit">

        <button type="submit" class="transit-btn">
            🚚 Mark as In Transit
        </button>

    </form>

<?php elseif ($request['status'] == "In Transit"): ?>

    <div class="transit-message">
        🚚 Order In Transit
    </div>

<a href="chat.php?request_id=<?php echo $request['id']; ?>" class="discuss-btn">
    💬 Discuss with Buyer
</a>


<?php elseif ($request['status'] == "Rejected"): ?>

    <div class="rejected-message">
        ✕ Request Rejected
    </div>

    
<?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <h2>📭 No Buyer Requests</h2>
            <p>You have not received any purchase requests yet.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>