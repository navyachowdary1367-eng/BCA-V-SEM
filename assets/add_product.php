
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] != "Farmer") {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $farmer_id = $_SESSION["user_id"];
    $crop_name = trim($_POST["crop_name"]);
    $category = strtolower(trim($_POST["category"]));
    $variety = trim($_POST["variety"]);
    $quantity = $_POST["quantity"];
    $unit = $_POST["unit"];
    $price = $_POST["price"];
    $harvest_date = $_POST["harvest_date"];
    $description = trim($_POST["description"]);

    $allowed_categories = ["vegetables", "grains", "pulses", "oilseeds"];

    if (!in_array($category, $allowed_categories, true)) {
        $message = "Please select a valid category.";
        $message_type = "error";
    } elseif (
        !isset($_FILES["product_image"]) ||
        $_FILES["product_image"]["error"] !== UPLOAD_ERR_OK
    ) {
        $message = "Please select a product image.";
        $message_type = "error";
    } else {

        $file = $_FILES["product_image"];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file["tmp_name"]);

        $allowed_types = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (
            !isset($allowed_types[$mime]) ||
            $file["size"] > 2 * 1024 * 1024
        ) {
            $message = "Invalid image. Use JPG, PNG or WEBP under 2 MB.";
            $message_type = "error";
        } else {

            $image_name = uniqid("crop_", true) . "." . $allowed_types[$mime];
            $image_path = __DIR__ . "/images/" . $image_name;

            if (!move_uploaded_file($file["tmp_name"], $image_path)) {
                $message = "Image upload failed.";
                $message_type = "error";
            } else {

                $check = $conn->prepare(
                    "SELECT id FROM products
                     WHERE farmer_id = ?
                     AND crop_name = ?
                     AND variety = ?
                     AND quantity = ?
                     AND unit = ?
                     AND price = ?
                     AND harvest_date = ?
                     AND description = ?
                     LIMIT 1"
                );

                $check->bind_param(
                    "issdsdss",
                    $farmer_id,
                    $crop_name,
                    $variety,
                    $quantity,
                    $unit,
                    $price,
                    $harvest_date,
                    $description
                );

                $check->execute();
                $result = $check->get_result();

                if ($result->num_rows > 0) {

                    unlink($image_path);

                    $message = "This product is already added.";
                    $message_type = "error";

                } else {

                    $stmt = $conn->prepare(
                        "INSERT INTO products
                        (farmer_id, crop_name, variety, quantity,
                         unit, price, harvest_date, description,
                         image, category)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "issdsdssss",
                        $farmer_id,
                        $crop_name,
                        $variety,
                        $quantity,
                        $unit,
                        $price,
                        $harvest_date,
                        $description,
                        $image_name,
                        $category
                    );

                    if ($stmt->execute()) {
                        $message = "Product added successfully!";
                        $message_type = "success";
                    } else {
                        unlink($image_path);
                        $message = "Unable to add product. Please try again.";
                        $message_type = "error";
                    }

                    $stmt->close();
                }

                $check->close();
            }
        }
    }
}
?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add Product - KisanConnect</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f3;
    color: #263238;
}

/* Header */

.header {
    background: #1b5e20;
    color: white;
    padding: 18px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 23px;
    font-weight: bold;
}

.back {
    color: white;
    text-decoration: none;
    background: #2e7d32;
    padding: 9px 17px;
    border-radius: 6px;
}

/* Page */

.page {
    min-height: calc(100vh - 65px);
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

.form-card {
    width: 100%;
    max-width: 620px;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.09);
}

.form-card h1 {
    margin: 0;
    text-align: center;
    color: #1b5e20;
    font-size: 27px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin: 10px 0 30px;
    font-size: 14px;
}

/* Messages */

.success,
.error {
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 20px;
    text-align: center;
}

.success {
    background: #e8f5e9;
    color: #1b5e20;
    border: 1px solid #a5d6a7;
}

.error {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ef9a9a;
}

/* Form */

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: bold;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #d0d7d1;
    border-radius: 7px;
    padding: 12px 14px;
    font-size: 14px;
    font-family: Arial, sans-serif;
}

.form-group input,
.form-group select {
    height: 46px;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2e7d32;
}

/* Button */

.submit-button {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 7px;
    background: #2e7d32;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.submit-button:hover {
    background: #1b5e20;
}

/* Mobile */

@media (max-width: 600px) {

    .form-card {
        padding: 28px 20px;
    }

    .header {
        padding: 15px 20px;
    }

}

</style>

</head>

<body>


<header class="header">

    <div class="logo">
        🌾 KisanConnect
    </div>

    <a href="farmer_dashboard.php" class="back">
        ← Dashboard
    </a>

</header>


<div class="page">

    <div class="form-card">

        <h1>Add Your Product</h1>

        <p class="subtitle">
            List your agricultural produce for verified buyers.
        </p>


        <?php if ($message != "") { ?>

            <div class="<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <form method="POST" action="add_product.php"
      enctype="multipart/form-data">
      <!-- Crop Name -->

            <div class="form-group">

                <label>Crop Name</label>

                <input
                    type="text"
                    name="crop_name"
                    placeholder="Example: Tomatoes"
                    required
                >

            </div>



<!-- Product Category -->
<div class="form-group">
    <label>Product Category</label>

    <select name="category" required>
        <option value="">Select Category</option>
        <option value="vegetables">Vegetables</option>
        <option value="grains">Grains</option>
        <option value="pulses">Pulses</option>
        <option value="oilseeds">Oilseeds</option>
    </select>
</div>
<!-- Product Image -->
<div class="form-group">
    <label>Choose Product Image</label>

    <input
        type="file"
        name="product_image"
        accept="image/jpeg,image/png,image/webp"
        required
    >

    <small>Select a crop photo (maximum 2 MB).</small>
</div>



           
            <!-- Variety -->

            <div class="form-group">

                <label>Variety / Quality</label>

                <input
                    type="text"
                    name="variety"
                    placeholder="Example: Grade A"
                >

            </div>


            <!-- Quantity -->

            <div class="form-group">

                <label>Quantity</label>

                <input
                    type="number"
                    name="quantity"
                    step="0.01"
                    min="0.01"
                    placeholder="Enter quantity"
                    required
                >

            </div>


            <!-- Unit -->

            <div class="form-group">

                <label>Unit</label>

                <select name="unit" required>

                    <option value="Quintal">
                        Quintal
                    </option>

                    <option value="Kg">
                        Kilogram (Kg)
                    </option>

                    <option value="Ton">
                        Ton
                    </option>

                </select>

            </div>


            <!-- Price -->

            <div class="form-group">

                <label>Price per Unit (₹)</label>

                <input
                    type="number"
                    name="price"
                    step="0.01"
                    min="0"
                    placeholder="Enter price"
                    required
                >

            </div>


            <!-- Harvest Date -->

            <div class="form-group">

                <label>Harvest Date</label>

                <input
                    type="date"
                    name="harvest_date"
                    required
                >

            </div>


            <!-- Stock Status -->

            <div class="form-group">

                <label>Stock Status</label>

                <select name="stock_status">

                    <option value="Ready Stock">
                        Ready Stock
                    </option>

                    <option value="Standing Crop">
                        Standing Crop
                    </option>

                </select>

            </div>
            

            <!-- Description -->

            <div class="form-group">

                <label>Product Description</label>

                <textarea
                    name="description"
                    placeholder="Describe your crop quality, location, or other details..."
                ></textarea>

            </div>


            <button
                type="submit"
                class="submit-button"
            >
                + Add Product
            </button>


        </form>

    </div>

</div>

</body>

</html>