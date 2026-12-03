<?php

session_start();

include "db.php";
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
$listing_sql = "
    SELECT COUNT(*) AS total_listings
    FROM products
    WHERE farmer_id = ?
    AND status = 'Active'
";

$listing_stmt = $conn->prepare($listing_sql);
$listing_stmt->bind_param("i", $farmer_id);
$listing_stmt->execute();

$listing_result = $listing_stmt->get_result();
$listing_data = $listing_result->fetch_assoc();

$total_listings = $listing_data['total_listings'];
$total_crops_sql = "
    SELECT COUNT(DISTINCT crop_name) AS total_crops
    FROM products
    WHERE farmer_id = ?
";

$total_crops_stmt = $conn->prepare($total_crops_sql);
$total_crops_stmt->bind_param("i", $farmer_id);
$total_crops_stmt->execute();

$total_crops_result = $total_crops_stmt->get_result();
$total_crops_data = $total_crops_result->fetch_assoc();

$total_crops = $total_crops_data['total_crops'];
$active_sql = "
    SELECT id, crop_name
    FROM products
    WHERE farmer_id = ?
    AND status = 'Active'
    ORDER BY crop_name
";

$active_stmt = $conn->prepare($active_sql);
$active_stmt->bind_param("i", $farmer_id);
$active_stmt->execute();
$active_result = $active_stmt->get_result();
$sales_sql = "
    SELECT COALESCE(
        SUM(
            CASE
                WHEN br.status IN ('Accepted', 'In Transit')
                THEN br.offered_price
                ELSE 0
            END
        ),
        0
    ) AS total_sales
    FROM buyer_requests br
    JOIN products p
        ON br.product_id = p.id
    WHERE p.farmer_id = ?
";

$sales_stmt = $conn->prepare($sales_sql);
$sales_stmt->bind_param("i", $farmer_id);
$sales_stmt->execute();

$sales_result = $sales_stmt->get_result();
$sales_data = $sales_result->fetch_assoc();

$total_sales = $sales_data['total_sales'];
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "Farmer") {
    header("Location: login.php");
    exit();
}

$farmer_name = $_SESSION["full_name"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Farmer Dashboard - KisanConnect</title>

<style>
.request-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 16px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.request-card h3 {
    margin: 0 0 12px;
    color: #2e7d32;
    font-size: 18px;
}

.request-row {
    margin: 7px 0;
    font-size: 14px;
    color: #444;
}

.request-row strong {
    color: #222;
}

.request-message {
    background: #f5f7f5;
    padding: 10px;
    border-radius: 8px;
    margin-top: 10px;
    color: #333;
}

.request-status {
    display: inline-block;
    margin-top: 10px;
    padding: 5px 12px;
    border-radius: 20px;
    background: #fff3cd;
    color: #856404;
    font-size: 13px;
    font-weight: bold;
}
.request-card-link {
    text-decoration: none;
    color: inherit;
    cursor: pointer;
    transition: 0.3s;
}

.request-card-link:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.request-card-link h3 {
    color: #2e7d32;
}

.request-card-link p {
    margin-top: 8px;
    color: #666;
    font-size: 13px;
}
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    color: #222;
}
.dashboard {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}
.welcome {
    background: #ffffff;
    padding: 28px 30px;
    border-radius: 16px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border-left: 5px solid #2e7d32;
}

.welcome h1 {
    margin: 0 0 8px;
    color: #2e7d32;
    font-size: 28px;
}

.welcome p {
    margin: 0;
    color: #666;
    font-size: 15px;
}
.stat-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border-top: 4px solid #2e7d32;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.stat-card h3 {
    margin: 0 0 12px;
    color: #555;
    font-size: 16px;
}

.stat-card .number {
    font-size: 28px;
    font-weight: bold;
    color: #2e7d32;
}
.stat-card,
.request-card-link {
    box-sizing: border-box;
    min-height: 130px;
}
.request-card-link p {
    margin: 8px 0 0;
}
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 30px;
    width: 100%;
}

.stats .stat-card {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 150px;
    box-sizing: border-box;
    background: #ffffff;
    padding: 22px;
    border-radius: 16px;
    border-top: 4px solid #2E7D32;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.stats a.clickable-stat {
    color: inherit;
    text-decoration: none;
    cursor: pointer;
}

.stats a.clickable-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.stats .clickable-stat p {
    color: #2E7D32;
    font-size: 13px;
    font-weight: bold;
    margin-top: 12px;
}

@media (max-width: 900px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 500px) {
    .stats {
        grid-template-columns: 1fr;
    }
}
/* FORCE GREEN DASHBOARD BUTTONS */

.dashboard-buttons {
    display: flex !important;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 18px;
}

.dashboard-buttons a.dashboard-btn {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    background: #2E7D32 !important;
    color: #ffffff !important;
    padding: 14px 24px !important;
    border: none !important;
    border-radius: 10px !important;
    text-decoration: none !important;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    transition: 0.3s;
}

.dashboard-buttons a.dashboard-btn:hover {
    background: #1B5E20 !important;
    color: white !important;
    transform: translateY(-3px);
}
</style>


</head>

<body>


<!-- Header -->

<header class="dashboard-header">

    <div class="logo">
        🌾 KisanConnect
    </div>

    <a href="logout.php" class="logout">
        Logout
    </a>

</header>


<!-- Dashboard -->

<main class="dashboard">


    <!-- Welcome -->

    <div class="welcome">

        <h1>
            Welcome, <?php echo htmlspecialchars($farmer_name); ?> 👋
        </h1>

        <p>
            Manage your farm products, buyer requests and sales from one place.
        </p>

    </div>


    <!-- Weather -->

    <div class="weather-card">

        <h3>🌤️ Today's Farm Advisory</h3>

        <p>
            Weather conditions are suitable for regular crop monitoring.
            Keep your crops protected and maintain proper irrigation.
        </p>

    </div>


    <!-- Statistics -->

    <!-- Statistics -->

<div class="stats">

    <!-- Total Crops -->
    <a href="#my-crops" class="stat-card clickable-stat">

        <h3>🌱 Total Crops</h3>

        <div class="number">
            <?php echo $total_crops; ?>
        </div>

        <p>View all crops →</p>

    </a>

    <!-- Active Listings -->
    <a href="#active-listings" class="stat-card clickable-stat">

        <h3>📦 Active Listings</h3>

        <div class="number">
            <?php echo $total_listings; ?>
        </div>

        <p>View active products →</p>

    </a>

    <!-- Buyer Requests -->
    <a href="buyer_requests.php" class="stat-card clickable-stat">

        <h3>📩 Buyer Requests</h3>

        <div class="number">
            <?php echo $request_result->num_rows; ?>
        </div>

        <p>View all requests →</p>

    </a>

    <!-- Total Sales -->
    <div class="stat-card">

        <h3>💰 Total Sales</h3>

        <div class="number">
            ₹<?php echo number_format($total_sales, 2); ?>
        </div>

    </div>

</div>


<!-- Complaint Box -->
<div class="section">

    <h2>📩 Complaint Box</h2>

    <p>
        Report an issue, view your complaints, and check updates from Admin.
    </p>

    <div class="dashboard-buttons">

        <a href="my_complaints.php" class="dashboard-btn complaint-btn">
            📩 Submit / View Complaints
        </a>

    </div>

</div>


<!-- Quick Actions -->
<div class="section">

    <h2>⚡ Quick Actions</h2>

    <p>
        Add your agricultural products or explore the marketplace.
    </p>

    <div class="dashboard-buttons">

        <a href="add_product.php" class="dashboard-btn add-btn">
            ➕ Add Product
        </a>

        <a href="marketplace.php" class="dashboard-btn marketplace-btn">
            🛒 View Marketplace
        </a>

    </div>

</div>
<!-- Active Listings -->

<div class="section" id="active-listings">

    <h2>📦 My Active Listings</h2>

    <p>All your currently active marketplace products.</p>

    <div class="crop-list">

        <?php if ($active_result->num_rows > 0): ?>

            <?php while ($item = $active_result->fetch_assoc()): ?>

                <div class="crop">
                    🌾
                    <?php echo htmlspecialchars($item['crop_name']); ?>

                    <span style="color: #2E7D32; font-weight: bold;">
                        - Active
                    </span>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No active listings available.</p>

        <?php endif; ?>

    </div>

</div>

    <!-- Crops -->

<div class="section" id="my-crops">

    <h2>🌱 My Crops</h2>


    <div class="crop-list">

        <?php
        $crop_sql = "
            SELECT DISTINCT crop_name
            FROM products
            WHERE farmer_id = ?
            ORDER BY crop_name
        ";

        $crop_stmt = $conn->prepare($crop_sql);
        $crop_stmt->bind_param("i", $farmer_id);
        $crop_stmt->execute();
        $crop_result = $crop_stmt->get_result();
        ?>

        <?php if ($crop_result->num_rows > 0): ?>

            <?php while ($crop = $crop_result->fetch_assoc()): ?>

                <div class="crop">
                    🌱 <?php echo htmlspecialchars($crop['crop_name']); ?>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="crop">
                No crops added yet.
            </div>

        <?php endif; ?>

    </div>

</div>


    


    <!-- Buyer Activity -->

    
</main>

</body>

</html>