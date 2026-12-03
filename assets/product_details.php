<?php

session_start();
include "db.php";
$message = "";
if (isset($_GET['request']) && $_GET['request'] === 'success') {
    $message = "Purchase request sent successfully!";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "Buyer") {

        $message = "Please login as a Buyer to send a purchase request.";

    } else {
        $product_id = intval($_POST['product_id']);

        $buyer_id = $_SESSION['user_id'];
        $quantity = $_POST['quantity'];
        $offered_price = $_POST['offered_price'];
        $delivery_option = $_POST['delivery_option'];
        $request_message = $_POST['message'];

        $stmt_request = $conn->prepare("
            INSERT INTO buyer_requests
            (product_id, buyer_id, quantity, offered_price, delivery_option, message)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt_request->bind_param(
            "iiddss",
            $product_id,
            $buyer_id,
            $quantity,
            $offered_price,
            $delivery_option,
            $request_message
        );

        
if ($stmt_request->execute()) {
    header("Location: product_details.php?id=" . $product_id . "&request=success");
    exit();
} else {
    $message = "Unable to send purchase request.";
}

    }
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product.");
}

$product_id = intval($_GET['id']);
if ($product_id <= 0) {
    die("Invalid product ID.");
}

$stmt = $conn->prepare("
    SELECT 
        products.*,
        users.full_name AS farmer_name
    FROM products
    JOIN users ON products.farmer_id = users.id
    WHERE products.id = ?
");

$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Details - KisanConnect</title>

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
            max-width: 1100px;
            margin: 35px auto;
        }

        .back {
            color: #1b5e20;
            text-decoration: none;
            font-weight: bold;
        }

        .product-card {
            background: white;
            margin-top: 20px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .crop-icon {
            font-size: 55px;
        }

        .product-title {
            color: #1b5e20;
            margin-bottom: 5px;
        }

        .verified {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin: 8px 0 20px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 20px;
        }

        .detail-box {
            background: #f8faf8;
            padding: 15px;
            border-radius: 10px;
        }

        .detail-box strong {
            display: block;
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .price {
            font-size: 25px;
            color: #1b5e20;
            font-weight: bold;
        }

        .description {
            margin-top: 25px;
            line-height: 1.6;
        }

        .farmer-box {
            margin-top: 25px;
            padding: 18px;
            background: #f1f8e9;
            border-radius: 10px;
        }

        .actions {
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }

        .call {
            background: #2e7d32;
            color: white;
        }

        .whatsapp {
            background: #43a047;
            color: white;
        }

        .request-section {
            background: white;
            margin-top: 25px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .request-section h2 {
            color: #1b5e20;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #1b5e20;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .info {
            margin-top: 20px;
            padding: 15px;
            background: #fff8e1;
            border-radius: 8px;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            .details {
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
        <a href="marketplace.php">Marketplace</a>
        <a href="farmer_dashboard.php">Dashboard</a>
    </div>
</div>

<div class="container">

    <a href="marketplace.php" class="back">← Back to Marketplace</a>
<?php
$crop = strtolower($product["crop_name"]);

if (strpos($crop, "tomato") !== false) {
    $image = "images/tomato.jpg";
} elseif (strpos($crop, "onion") !== false) {
    $image = "images/onion.jpg";
} elseif (strpos($crop, "maize") !== false) {
    $image = "images/maize.jpg";
} elseif (strpos($crop, "paddy") !== false || strpos($crop, "rice") !== false) {
    $image = "images/paddy.jpg";
} elseif (strpos($crop, "potato") !== false) {
    $image = "images/potato.jpg";
} elseif (strpos($crop, "chilli") !== false || strpos($crop, "chili") !== false) {
    $image = "images/chilli.jpg";
} else {
    $image = "images/default.jpg";
}
?>

<img src="<?php echo $image; ?>"
     alt="<?php echo htmlspecialchars($product['crop_name']); ?>"
     style="width:300px; height:220px; object-fit:cover; border-radius:12px;">
    <div class="product-card">

   

        <h1 class="product-title">
            <?php echo htmlspecialchars($product['crop_name']); ?>
        </h1>

        <span class="verified">✓ Verified Farmer</span>

        <div class="details">

            <div class="detail-box">
                <strong>Variety / Quality</strong>
                <?php echo htmlspecialchars($product['variety']); ?>
            </div>

            <div class="detail-box">
                <strong>Available Quantity</strong>
                <?php echo htmlspecialchars($product['quantity']); ?>
                <?php echo htmlspecialchars($product['unit']); ?>
            </div>

            <div class="detail-box">
                <strong>Price</strong>
                <span class="price">
                   ₹<?php echo number_format($product['price'], 2); ?>
 / <?php echo htmlspecialchars($product['unit']); ?>
                </span>
            </div>

            <div class="detail-box">
                <strong>Harvest Date</strong>
                <?php echo htmlspecialchars($product['harvest_date']); ?>
            </div>

        </div>

        <div class="farmer-box">
            <strong>👨‍🌾 Farmer</strong><br>
            <?php echo htmlspecialchars($product['farmer_name']); ?>
            <br>
            <span style="color:#2e7d32;">✓ KisanConnect Verified</span>
        </div>

        <div class="description">
            <h3>Product Description</h3>

            <p>
                <?php
                echo !empty($product['description'])
                    ? htmlspecialchars($product['description'])
                    : "Fresh agricultural produce directly from the farmer.";
                ?>
            </p>
        </div>

        <div class="actions">
            <a href="#" class="btn call">📞 Call Farmer</a>
            <a href="#" class="btn whatsapp">💬 WhatsApp</a>
        </div>

    </div>

    <div class="request-section">
        <?php if (!empty($message)) { ?>

    <div style="
        margin-bottom:20px;
        padding:15px;
        background:#e8f5e9;
        color:#2e7d32;
        border-radius:8px;
        font-weight:bold;
    ">
        <?php echo htmlspecialchars($message); ?>
    </div>

<?php } ?>

        <h2>🛒 Send Purchase Request</h2>

        <p>
            Interested in this product? Send your quantity and price offer
            directly to the farmer.
        </p>
        <form method="POST"
      action="product_details.php?id=<?php echo $product_id; ?>"
      onsubmit="this.querySelector('button[type=submit]').disabled = true;
                this.querySelector('button[type=submit]').innerText = 'Sending...';">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

        <label>Required Quantity</label>
            <input type="number"
                   name="quantity"
                   step="0.01"
                   min="0.01"
                   placeholder="Enter quantity"
                   required>

            <label>Your Offered Price</label>
            <input type="number"
                   name="offered_price"
                   step="0.01"
                   min="0"
                   placeholder="Enter price per unit"
                   required>

            <label>Delivery / Pickup Option</label>

            <select name="delivery_option" required>
                <option value="Pickup">Pickup from Farmer</option>
                <option value="Mandi Drop">Mandi Drop</option>
            </select>

            <label>Message to Farmer</label>

            <textarea name="message"
                      placeholder="Write your message or requirements"></textarea>

            <button type="submit" class="submit-btn">
                Send Purchase Request
            </button>

        </form>

        <div class="info">
            <strong>💰 Advance Estimate:</strong>
            A 10% advance estimate can be calculated from the proposed
            deal value. This is only a demonstration feature for the
            academic project and is not a real payment or escrow service.
        </div>

    </div>

</div>

</body>
</html>