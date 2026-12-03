<?php

session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Admin") {
    header("Location: login.php");
    exit();
}

$users_count = 0;
$products_count = 0;
$requests_count = 0;
$complaints_count = 0;

$total_transactions = 0;
$total_transaction_value = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM users");

if ($row = $result->fetch_assoc()) {
    $users_count = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM products");

if ($row = $result->fetch_assoc()) {
    $products_count = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM buyer_requests");

if ($row = $result->fetch_assoc()) {
    $requests_count = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status = 'Open'");

if ($row = $result->fetch_assoc()) {
    $complaints_count = $row['total'];
}

$result = $conn->query("
    SELECT
        COUNT(*) AS total_transactions,
        COALESCE(SUM(offered_price), 0) AS total_value
    FROM buyer_requests
    WHERE status IN ('Accepted', 'In Transit')
");

if ($row = $result->fetch_assoc()) {
    $total_transactions = $row['total_transactions'];
    $total_transaction_value = $row['total_value'];
}
$transaction_sql = "
    SELECT
        br.id,
        buyer.full_name AS buyer_name,
        farmer.full_name AS farmer_name,
        p.crop_name,
        br.quantity,
        br.offered_price,
        br.status,
        br.created_at
    FROM buyer_requests br
    JOIN users buyer
        ON br.buyer_id = buyer.id
    JOIN products p
        ON br.product_id = p.id
    JOIN users farmer
        ON p.farmer_id = farmer.id
    WHERE br.status IN ('Accepted', 'In Transit')
    ORDER BY br.created_at DESC
";

$transaction_result = $conn->query($transaction_sql);
?>
<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard - KisanConnect</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #333;
        }

        .header {
            background: #1b5e20;
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 28px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }

        .welcome h1 {
            color: #1b5e20;
            margin-top: 0;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 25px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .stat-icon {
            font-size: 32px;
        }

        .stat h2 {
            color: #1b5e20;
            margin: 8px 0;
        }

        .stat p {
            color: #666;
            margin: 0;
        }

        .section {
            background: white;
            margin-top: 25px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .section h2 {
            color: #1b5e20;
            margin-top: 0;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .management-card {
            background: #f8faf8;
            border: 1px solid #e0e0e0;
            padding: 22px;
            border-radius: 10px;
        }

        .management-card h3 {
            color: #1b5e20;
            margin-top: 0;
        }

        .management-card p {
            color: #666;
            line-height: 1.5;
        }

        .button {
            display: inline-block;
            background: #1b5e20;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 7px;
            font-weight: bold;
        }

        .button.secondary {
            background: #388e3c;
        }

        .report {
            background: #f1f8e9;
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .report strong {
            color: #1b5e20;
        }

        .notice {
            background: #fff8e1;
            padding: 18px;
            border-radius: 10px;
            margin-top: 20px;
            line-height: 1.5;
        }

        @media (max-width: 850px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .management-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 600px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 15px 20px;
            }

            .container {
                width: 92%;
            }

        }
        .transaction-section {
    background: white;
    margin-top: 30px;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.transaction-section h2 {
    margin-top: 0;
    color: #1b5e20;
}

.transaction-table {
    width: 100%;
    overflow-x: auto;
}

.transaction-table table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.transaction-table th {
    background: #2e7d32;
    color: white;
    padding: 14px;
    text-align: left;
}

.transaction-table td {
    padding: 13px;
    border-bottom: 1px solid #e0e0e0;
}

.transaction-table tr:hover {
    background: #f5faf5;
}

.transaction-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.transaction-status.accepted {
    background: #e8f5e9;
    color: #2e7d32;
}

.transaction-status.transit {
    background: #e3f2fd;
    color: #1565c0;
}

.no-transactions {
    color: #777;
    padding: 20px 0;
}

    </style>

</head>

<body>


<div class="header">

    <h2>🌾 KisanConnect Admin</h2>

    <div>

        <a href="index.php">Home</a>

        <a href="logout.php">Logout</a>

    </div>

</div>


<div class="container">


    <div class="welcome">

        <h1>Admin Dashboard 📊</h1>

        <p>
            Manage users, agricultural listings, purchase requests,
            grievances and platform information from one place.
        </p>

    </div>


    <!-- STATISTICS -->

    <div class="stats">
        <div class="stat-card">
    <h3>💳 Total Transactions</h3>
    <div class="number">
        <?php echo $total_transactions; ?>
    </div>
    <p>Completed & Active Transactions</p>
</div>

<div class="stat-card">
    <h3>💰 Transaction Value</h3>
    <div class="number">
        ₹<?php echo number_format($total_transaction_value, 2); ?>
    </div>
    <p>Total Transaction Value</p>.stats:
</div>


       
<div class="stat">

    <div class="stat-icon">👥</div>

    <h2>
        <a href="admin_users.php"
           style="color: #1b5e20; text-decoration: none;"
           title="View complete user details and transactions">
            <?php echo $users_count; ?>
        </a>
    </h2>

    <p>Total Users</p>

    <a href="admin_users.php"
       class="button"
       style="margin-top: 12px;">
        View User Details
    </a>

</div>


        <div class="stat">

            <div class="stat-icon">🌾</div>

            <h2>
                <?php echo $products_count; ?>
            </h2>

            <p>Active Listings</p>

        </div>


        <div class="stat">

            <div class="stat-icon">🛒</div>

            <h2>
                <?php echo $requests_count; ?>
            </h2>

            <p>Purchase Requests</p>

        </div>


        
<div class="stat">
    <div class="stat-icon">📢</div>

    <h2>
        <a href="admin_complaints.php"
           style="color: #1b5e20; text-decoration: none;">
            <?php echo $complaints_count; ?>
        </a>
    </h2>

    <p>Open Complaints</p>

    <a href="admin_complaints.php"
       class="button"
       style="margin-top: 12px;">
        View Complaints
    </a>
</div>



    </div>


    <!-- PLATFORM PERFORMANCE -->

    <div class="section">

        <h2>📈 Platform Performance</h2>

        <div class="management-grid">


            <div class="management-card">

                <h3>💰 Gross Trade Value</h3>

                <p>
                    Total platform trade value shown in the academic
                    prototype.
                </p>

                <h2>₹14.8 Cr+</h2>

            </div>


            <div class="management-card">

                <h3>📊 Middleman Savings</h3>

                <p>
                    Estimated savings generated through direct farmer
                    and buyer connections.
                </p>

                <h2>+18.4%</h2>

            </div>


        </div>

    </div>


    <!-- MANAGEMENT -->

    <div class="section">

        <h2>⚙️ Platform Management</h2>

        <div class="management-grid">


            <div class="management-card">

                <h3>👥 KYC Management</h3>

                <p>
                    Review and manage farmer and buyer account
                    verification information.
                </p>

                <a href="#" class="button">
                    Manage KYC
                </a>

            </div>


            <div class="management-card">

                <h3>📋 Listing Audits</h3>

                <p>
                    Monitor agricultural products listed by farmers
                    on the marketplace.
                </p>

                <a href="marketplace.php" class="button">
                    View Listings
                </a>

            </div>


            <div class="management-card">

                <h3>📢 APMC Broadcast</h3>

                <p>
                    Share market-price and agricultural information
                    with platform users.
                </p>

                <a href="agri_info.php" class="button secondary">
                    View Agri Information
                </a>

            </div>


            <div class="management-card">

                <h3>🎫 Grievance Arbitration</h3>

                <p>
                    Review open complaints submitted by users and
                    manage their status.
                </p>

                <a href="#" class="button">
                    Review Complaints
                </a>

            </div>


        </div>

    </div>


    <!-- ACADEMIC REPORT -->

    <div class="section">

        <h2>📄 Academic Project Report</h2>

        <div class="report">

            <p>
                <strong>KisanConnect</strong> is an academic BCA project
                designed to connect farmers and buyers through a
                digital agricultural marketplace.
            </p>

            <p>
                Current database statistics:
            </p>

            <ul>

                <li>
                    Users:
                    <?php echo $users_count; ?>
                </li>

                <li>
                    Product Listings:
                    <?php echo $products_count; ?>
                </li>

                <li>
                    Purchase Requests:
                    <?php echo $requests_count; ?>
                </li>

                <li>
                    Open Complaints:
                    <?php echo $complaints_count; ?>
                </li>

            </ul>

        </div>

        <div class="notice">

            📌 <strong>Prototype Note:</strong>
            The financial figures shown in the performance section
            are demonstration values for the academic prototype.
            They are not real transaction records.

        </div>

    </div>


</div>
<div class="transaction-section">

    <h2>💳 Transaction History</h2>

    <?php if ($transaction_result->num_rows > 0): ?>

        <div class="transaction-table">

            <table>

                <thead>
                    <tr>
                        <th>Buyer</th>
                        <th>Farmer</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($transaction = $transaction_result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($transaction['buyer_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($transaction['farmer_name']); ?>
                            </td>

                            <td>
                                🌾 <?php echo htmlspecialchars($transaction['crop_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($transaction['quantity']); ?>
                            </td>

                            <td>
                                ₹<?php echo number_format($transaction['offered_price'], 2); ?>
                            </td>

                            <td>

                                <?php if ($transaction['status'] == "Accepted"): ?>

                                    <span class="transaction-status accepted">
                                        ✓ Accepted
                                    </span>

                                <?php elseif ($transaction['status'] == "In Transit"): ?>

                                    <span class="transaction-status transit">
                                        🚚 In Transit
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?php echo htmlspecialchars($transaction['created_at']); ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="no-transactions">
            No transactions available yet.
        </p>

    <?php endif; ?>

</div>



</body>

</html>