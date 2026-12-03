<?php

session_start();
include "db.php";

$prices = $conn->query("
    SELECT crop_name, market_name, min_price, max_price, modal_price, price_date
    FROM mandi_prices
    ORDER BY price_date DESC
    LIMIT 10
");

$information = $conn->query("
    SELECT id, title, category, description, created_at
    FROM agri_information
    ORDER BY created_at DESC
    LIMIT 10
");

?>
<!DOCTYPE html>
<html>

<head>

    <title>Agri Information & Support - KisanConnect</title>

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

        .hero {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }

        .hero h1 {
            color: #1b5e20;
            margin-top: 0;
        }

        .hero p {
            color: #666;
            line-height: 1.6;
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

        .price-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .price-card {
            background: #f8faf8;
            padding: 18px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }

        .price-card h3 {
            margin-top: 0;
            color: #1b5e20;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #2e7d32;
        }

        .market {
            color: #666;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-card {
            padding: 20px;
            background: #f8faf8;
            border-radius: 10px;
            border-left: 5px solid #2e7d32;
        }

        .info-card h3 {
            color: #1b5e20;
            margin-top: 0;
        }

        .info-card p {
            line-height: 1.6;
            color: #555;
        }

        .support-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .support-card {
            background: #f1f8e9;
            padding: 22px;
            border-radius: 10px;
            text-align: center;
        }

        .support-card .icon {
            font-size: 35px;
        }

        .support-card h3 {
            color: #1b5e20;
        }

        .support-card p {
            color: #555;
            line-height: 1.5;
        }

        .support-card a {
            display: inline-block;
            margin-top: 8px;
            padding: 10px 15px;
            background: #1b5e20;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1b5e20;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            color: #777;
            padding: 10px 0;
        }

        @media (max-width: 850px) {

            .price-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .support-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 600px) {

            .price-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 15px 20px;
            }

            .container {
                width: 92%;
            }

        }

    </style>

</head>

<body>


<div class="header">

    <h2>🌾 KisanConnect</h2>

    <div>

        <a href="index.php">Home</a>

        <a href="marketplace.php">Marketplace</a>

        <?php if (isset($_SESSION['user_id'])) { ?>

            <a href="logout.php">Logout</a>

        <?php } else { ?>

            <a href="login.php">Login</a>

        <?php } ?>

    </div>

</div>


<div class="container">

    <a href="index.php" class="back">← Back to Home</a>


    <div class="hero">

        <h1>🌾 Agri Information & Support</h1>

        <p>
            Stay updated with agricultural market prices, farming information,
            government schemes, weather guidance and farmer support services.
        </p>

    </div>


    <!-- APMC MARKET PRICES -->

    <div class="section">

        <h2>📈 APMC Market Prices</h2>

        <p>
            Latest market information available in KisanConnect.
        </p>


        <?php if ($prices && $prices->num_rows > 0) { ?>

            <div class="price-grid">

                <?php while ($price = $prices->fetch_assoc()) { ?>

                    <div class="price-card">

                        <h3>
                            🌾 <?php echo htmlspecialchars($price['crop_name']); ?>
                        </h3>

                        <div class="market">

                            <?php echo htmlspecialchars($price['market_name']); ?>

                        </div>

                        <p>
                            Minimum:
                            ₹<?php echo number_format($price['min_price'], 2); ?>
                        </p>

                        <p>
                            Maximum:
                            ₹<?php echo number_format($price['max_price'], 2); ?>
                        </p>

                        <p class="price">

                            Modal:
                            ₹<?php echo number_format($price['modal_price'], 2); ?>

                        </p>

                        <small>

                            Date:
                            <?php echo htmlspecialchars($price['price_date']); ?>

                        </small>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <p class="empty">
                No market price information has been added yet.
            </p>

        <?php } ?>

    </div>


    <!-- WEATHER -->

    <div class="section">

        <h2>🌦️ Weather Advisory</h2>

        <div class="info-card">

            <h3>Today's Farming Advisory</h3>

            <p>
                Monitor local weather conditions before irrigation,
                spraying and harvesting. Farmers should follow suitable
                precautions during heavy rain or strong winds.
            </p>

        </div>

    </div>


    <!-- GOVERNMENT SCHEMES -->

    <div class="section">

        <h2>🏛️ Government Schemes</h2>

        <div class="info-grid">

            <div class="info-card">

                <h3>PM-KISAN</h3>

                <p>
                    Information about farmer income-support schemes and
                    eligibility can be provided through the platform.
                </p>

            </div>


            <div class="info-card">

                <h3>PM Fasal Bima Yojana</h3>

                <p>
                    Farmers can learn about crop insurance, coverage
                    information and application guidance.
                </p>

            </div>

        </div>

    </div>


    <!-- AGRICULTURAL INFORMATION -->

    <div class="section">

        <h2>📚 Agricultural Knowledge</h2>


        <?php if ($information && $information->num_rows > 0) { ?>

            <div class="info-grid">

                <?php while ($info = $information->fetch_assoc()) { ?>

                    <div class="info-card">

                        <h3>
                            <?php echo htmlspecialchars($info['title']); ?>
                        </h3>

                        <strong>
                            <?php echo htmlspecialchars($info['category']); ?>
                        </strong>

                        <p>
                            <?php echo nl2br(htmlspecialchars($info['description'])); ?>
                        </p>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <p class="empty">
                Agricultural information will appear here when added by the administrator.
            </p>

        <?php } ?>

    </div>


    <!-- SUPPORT -->

    <div class="section">

        <h2>🆘 Farmer Support</h2>


        <div class="support-grid">


            <div class="support-card">

                <div class="icon">☎️</div>

                <h3>Kisan Call Center</h3>

                <p>
                    Get agricultural information and support through the
                    Kisan Call Center.
                </p>

                <a href="tel:18001801551">
                    Call 1800-180-1551
                </a>

            </div>


            <div class="support-card">

                <div class="icon">🎫</div>

                <h3>Grievance Support</h3>

                <p>
                    Farmers and buyers can submit complaints and track
                    their support requests.
                </p>

                <a href="#">
                    Submit Complaint
                </a>

            </div>


            <div class="support-card">

                <div class="icon">💡</div>

                <h3>Need Help?</h3>

                <p>
                    KisanConnect provides a simple platform for agricultural
                    information and marketplace support.
                </p>

                <a href="index.php">
                    Back to Home
                </a>

            </div>


        </div>

    </div>


</div>

</body>

</html>