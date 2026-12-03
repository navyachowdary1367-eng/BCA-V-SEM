<?php

session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Buyer") {
    header("Location: login.php");
    exit();
}
$buyer_id = $_SESSION['user_id'];

$stats_sql = "
    SELECT
        COUNT(*) AS total_requests,
        SUM(CASE WHEN status = 'Accepted' THEN 1 ELSE 0 END) AS accepted_quotes,
        SUM(CASE WHEN status = 'In Transit' THEN 1 ELSE 0 END) AS in_transit,
        COALESCE(
            SUM(
                CASE
                    WHEN status IN ('Accepted', 'In Transit')
                    THEN offered_price
                    ELSE 0
                END
            ),
            0
        ) AS purchase_volume
    FROM buyer_requests
    WHERE buyer_id = ?
";

$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $buyer_id);
$stats_stmt->execute();

$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();

$accepted_quotes = $stats['accepted_quotes'];
$total_requests = $stats['total_requests'];
$in_transit = $stats['in_transit'];
$purchase_volume = $stats['purchase_volume'];

$buyer_name = $_SESSION['full_name'];
$buyer_id = $_SESSION['user_id'];

$request_count = 0;

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM buyer_requests
    WHERE buyer_id = ?
");

$stmt->bind_param("i", $buyer_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $request_count = $row['total'];
}

$product_count = 0;

$result_products = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE status = 'Active'
");

if ($row = $result_products->fetch_assoc()) {
    $product_count = $row['total'];
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Buyer Dashboard - KisanConnect</title>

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
            max-width: 1150px;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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

        .stat h2 {
            color: #1b5e20;
            margin: 5px 0;
        }

        .stat p {
            margin: 0;
            color: #666;
        }

        .actions {
            margin-top: 30px;
        }

        .actions h2,
        .requests h2,
        .recommended h2 {
            color: #1b5e20;
        }

        .buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .button {
            background: #1b5e20;
            color: white;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .button.secondary {
            background: #388e3c;
        }

        .requests,
        .recommended {
            background: white;
            margin-top: 30px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #e8f5e9;
            color: #1b5e20;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .product {
            border: 1px solid #ddd;
            padding: 18px;
            border-radius: 10px;
        }

        .product h3 {
            color: #1b5e20;
            margin-top: 0;
        }

        .price {
            color: #1b5e20;
            font-weight: bold;
        }

        @media (max-width: 800px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

        }
        .status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.status.accepted {
    background: #e8f5e9;
    color: #2e7d32;
}

.status.rejected {
    background: #ffebee;
    color: #c62828;
}

.status.pending {
    background: #fff3cd;
    color: #856404;
}

    </style>

</head>

<body>

<div class="header">

    <h2>🌾 KisanConnect</h2>

    <div>

        <a href="marketplace.php">Marketplace</a>

        <a href="logout.php">Logout</a>

    </div>

</div>


<div class="container">

    <div class="welcome">

        <h1>Welcome, <?php echo htmlspecialchars($buyer_name); ?> 👋</h1>

        <p>
            Manage your produce requests and discover agricultural products
            directly from verified farmers.
        </p>

    </div>


    <div class="stats">

        <div class="stat">

            <h2><?php echo $total_requests; ?></h2>

            <p>My Requests</p>

        </div>
        <div class="stat">

    <h2><?php echo $accepted_quotes; ?></h2>

    <p>Accepted Quotes</p>

</div>



        


        <div class="stat">

            <h2><?php echo $in_transit; ?></h2>

            <p>In Transit</p>

        </div>
        <div class="stat">

    <h2>₹<?php echo number_format($purchase_volume, 2); ?></h2>

    <p>Purchase Volume</p>

</div>


        
    </div>
    <!-- Complaint Box -->

<div class="section">

    <h2>📩 Complaint Box</h2>

    <p>
        Report an issue, view your complaints, and check updates from Admin.
    </p>

    <div class="dashboard-buttons">

        <a href="my_complaints.php" class="add-product">
            Submit / View Complaints
        </a>

    </div>

</div>



    <div class="actions">

        <h2>Quick Actions</h2>

        <div class="buttons">

            <a href="marketplace.php" class="button">
                🛒 Explore Marketplace
            </a>

            <a href="marketplace.php" class="button secondary">
                🔍 Find Produce
            </a>

        </div>

    </div>


    <div class="s">

        <h2>📋 My Purchase Requests</h2>

        <?php

        $request_sql = "
    SELECT 
        buyer_requests.id,
        buyer_requests.quantity,
        buyer_requests.offered_price,
        buyer_requests.status,
        products.crop_name
    FROM buyer_requests
    JOIN products
    ON buyer_requests.product_id = products.id
    WHERE buyer_requests.buyer_id = ?
    ORDER BY buyer_requests.created_at DESC
";

        $request_stmt = $conn->prepare($request_sql);

        $request_stmt->bind_param("i", $buyer_id);

        $request_stmt->execute();

        $request_result = $request_stmt->get_result();
        $request_count_sql = "
    SELECT COUNT(*) AS total_requests
    FROM buyer_requests
    WHERE buyer_id = ?
";

$request_count_stmt = $conn->prepare($request_count_sql);
$request_count_stmt->bind_param("i", $_SESSION['user_id']);
$request_count_stmt->execute();

$request_count_result = $request_count_stmt->get_result();
$request_count_data = $request_count_result->fetch_assoc();

$total_requests = $request_count_data['total_requests'];

        ?>

        <?php if ($request_result->num_rows > 0) { ?>

            <table>

                <tr>
                    <th>Produce</th>
                    <th>Quantity</th>
                    <th>Offered Price</th>
                    <th>Status</th>
                </tr>

                <?php while ($request = $request_result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($request['crop_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($request['quantity']); ?>
                        </td>

                        <td>
                            ₹<?php echo number_format($request['offered_price'], 2); ?>
                        </td>
                        <td>
    <?php if ($request['status'] == "Accepted"): ?>

        <span class="status accepted">
            ✓ Accepted
        </span>

<?php elseif ($request['status'] == "In Transit"): ?>
    <span class="status transit">🚚 In Transit</span>
    <a href="chat.php?request_id=<?php echo $request['id']; ?>" class="discuss-btn">
    💬 Discuss with Farmer
</a>
    <?php elseif ($request['status'] == "Rejected"): ?>

        <span class="status rejected">
            ✕ Rejected
        </span>

    <?php else: ?>

        <span class="status pending">
            ⏳ Pending
        </span>
        <a href="chat.php?request_id=<?php echo $request['id']; ?>" class="discuss-btn">
    💬 Discuss with Farmer
</a>

    <?php endif; ?>
</td>

                        

                    </tr>

                <?php } ?>

            </table>

        <?php } else { ?>

            <p class="empty">
                You have not sent any purchase requests yet.
            </p>

        <?php } ?>

    </div>


    <div class="recommended">

        <h2>🌾 Recommended Produce</h2>

        <div class="product-grid">

            <?php

            $recommended = $conn->query("
                SELECT id, crop_name, variety, quantity, unit, price
                FROM products
                WHERE status = 'Active'
                ORDER BY created_at DESC
                LIMIT 3
            ");

            while ($item = $recommended->fetch_assoc()) {

            ?>

                <div class="product">

                    <h3>
                        🌾 <?php echo htmlspecialchars($item['crop_name']); ?>
                    </h3>

                    <p>
                        Variety:
                        <?php echo htmlspecialchars($item['variety']); ?>
                    </p>

                    <p>
                        Quantity:
                        <?php echo htmlspecialchars($item['quantity']); ?>
                        <?php echo htmlspecialchars($item['unit']); ?>
                    </p>

                    <p class="price">
                        ₹<?php echo number_format($item['price'], 2); ?>
                    </p>

                    <a
                        href="product_details.php?id=<?php echo $item['id']; ?>"
                        class="button"
                    >
                        View Details
                    </a>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>

</html>