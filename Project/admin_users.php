
<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Admin") {
    header("Location: login.php");
    exit();
}

$users = $conn->query(
    "SELECT id, full_name, email, user_type
     FROM users
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users - KisanConnect</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f8f2;
            color: #263328;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        h1 {
            color: #1b5e20;
        }

        .back {
            display: inline-block;
            background: #1b5e20;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .user-card {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
            overflow-x: auto;
        }

        .user-info {
            line-height: 1.8;
        }

        .role {
            display: inline-block;
            background: #e8f5e9;
            color: #1b5e20;
            padding: 4px 10px;
            border-radius: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 650px;
        }

        th, td {
            padding: 11px;
            border-bottom: 1px solid #e0e7df;
            text-align: left;
        }

        th {
            background: #1b5e20;
            color: white;
        }

        .empty {
            color: #777;
            padding: 12px 0;
        }

        .amount {
            white-space: nowrap;
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="admin_dashboard.php">
        ← Back to Admin Dashboard
    </a>

    <h1>Registered Users & Transactions</h1>
    <p>View user details and their buyer or farmer transactions.</p>

    <?php if ($users && $users->num_rows > 0): ?>

        <?php while ($user = $users->fetch_assoc()): ?>

            <div class="user-card">

                <h2>
                    <?php echo htmlspecialchars($user['full_name']); ?>
                </h2>

                <div class="user-info">
                    <strong>User ID:</strong>
                    <?php echo (int)$user['id']; ?><br>

                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user['email']); ?><br>

                    <strong>Account Type:</strong>
                    <span class="role">
                        <?php echo htmlspecialchars($user['user_type']); ?>
                    </span>
                </div>

                <h3>Transaction History</h3>

                <?php
                $transaction_sql = "
                    SELECT
                        br.id,
                        br.buyer_id,
                        p.farmer_id,
                        buyer.full_name AS buyer_name,
                        farmer.full_name AS farmer_name,
                        p.crop_name,
                        br.quantity,
                        br.offered_price,
                        br.delivery_option,
                        br.status,
                        br.created_at
                    FROM buyer_requests br
                    JOIN products p ON br.product_id = p.id
                    JOIN users buyer ON br.buyer_id = buyer.id
                    JOIN users farmer ON p.farmer_id = farmer.id
                    WHERE br.buyer_id = ? OR p.farmer_id = ?
                    ORDER BY br.created_at DESC
                ";

                $transaction_stmt = $conn->prepare($transaction_sql);
                $transaction_stmt->bind_param(
                    "ii",
                    $user['id'],
                    $user['id']
                );
                $transaction_stmt->execute();
                $transactions = $transaction_stmt->get_result();
                ?>

                <?php if ($transactions->num_rows > 0): ?>

                    <table>
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Role</th>
                                <th>Buyer</th>
                                <th>Farmer</th>
                                <th>Crop</th>
                                <th>Quantity</th>
                                <th>Offered Price</th>
                                <th>Delivery</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php while ($tr = $transactions->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo (int)$tr['id']; ?></td>

                                <td>
                                    <?php
                                    echo ((int)$tr['buyer_id'] === (int)$user['id'])
                                        ? "Buyer"
                                        : "Farmer";
                                    ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['buyer_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['farmer_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['crop_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['quantity']); ?>
                                </td>

                                <td class="amount">
                                    ₹<?php echo number_format((float)$tr['offered_price'], 2); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['delivery_option'] ?? 'N/A'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['status']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($tr['created_at']); ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>
                        </tbody>
                    </table>

                <?php else: ?>

                    <p class="empty">No transactions found for this user.</p>

                <?php endif; ?>

                <?php
                $transaction_stmt->close();
                ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No registered users found.</p>

    <?php endif; ?>

</div>
</body>
</html>
