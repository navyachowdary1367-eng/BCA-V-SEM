<?php

include "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}
$category = "";

if (isset($_GET["category"])) {
    $category = strtolower(trim($_GET["category"]));
}
if ($search != "" && $category != "") {

    $stmt = $conn->prepare(
        "SELECT products.*, users.full_name
         FROM products
         INNER JOIN users ON products.farmer_id = users.id
         WHERE products.status = 'Active'
         AND products.category = ?
         AND (products.crop_name LIKE ? OR products.variety LIKE ?)
         ORDER BY products.created_at DESC"
    );

    $search_value = "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $category,
        $search_value,
        $search_value
    );

    $stmt->execute();

    $products = $stmt->get_result();

} elseif ($search != "") {

    $stmt = $conn->prepare(
        "SELECT products.*, users.full_name
         FROM products
         INNER JOIN users ON products.farmer_id = users.id
         WHERE products.status = 'Active'
         AND (products.crop_name LIKE ? OR products.variety LIKE ?)
         ORDER BY products.created_at DESC"
    );

    $search_value = "%" . $search . "%";

    $stmt->bind_param(
        "ss",
        $search_value,
        $search_value
    );

    $stmt->execute();

    $products = $stmt->get_result();

} elseif ($category != "") {

    $stmt = $conn->prepare(
        "SELECT products.*, users.full_name
         FROM products
         INNER JOIN users ON products.farmer_id = users.id
         WHERE products.status = 'Active'
         AND products.category = ?
         ORDER BY products.created_at DESC"
    );

    $stmt->bind_param(
        "s",
        $category
    );

    $stmt->execute();

    $products = $stmt->get_result();

} else {

    $products = $conn->query(
        "SELECT products.*, users.full_name
         FROM products
         INNER JOIN users ON products.farmer_id = users.id
         WHERE products.status = 'Active'
         ORDER BY products.created_at DESC"
    );
}



?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Marketplace - KisanConnect</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f4;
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

.home-link {
    color: white;
    text-decoration: none;
    background: #2e7d32;
    padding: 9px 17px;
    border-radius: 6px;
}

/* Main */

.marketplace {
    max-width: 1200px;
    margin: auto;
    padding: 40px 20px;
}

/* Heading */

.heading {
    text-align: center;
    margin-bottom: 30px;
}

.heading h1 {
    margin: 0;
    color: #1b5e20;
    font-size: 30px;
}

.heading p {
    color: #6b756d;
}

/* Search */

.search-box {
    max-width: 700px;
    margin: 0 auto 25px;
    display: flex;
    gap: 10px;
}

.search-box input {
    flex: 1;
    height: 45px;
    border: 1px solid #d0d7d1;
    border-radius: 7px;
    padding: 0 15px;
    font-size: 14px;
}

.search-box button {
    width: 110px;
    border: none;
    border-radius: 7px;
    background: #2e7d32;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

/* Categories */

.categories {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 35px;
}

.category {
    padding: 9px 18px;
    background: white;
    border: 1px solid #d5e1d6;
    border-radius: 20px;
    color: #2e7d32;
    font-size: 14px;
}

/* Products */

.product-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.product-card {
    background: white;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.07);
}

.product-icon {
    height: 110px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f8e9;
    border-radius: 9px;
    font-size: 55px;
    margin-bottom: 18px;
}

.product-card h2 {
    margin: 0 0 8px;
    color: #1b5e20;
    font-size: 20px;
}

.farmer {
    color: #68736b;
    font-size: 13px;
    margin-bottom: 15px;
}

.details {
    border-top: 1px solid #eeeeee;
    padding-top: 14px;
}

.detail {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 14px;
}

.price {
    color: #1b5e20;
    font-size: 19px;
    font-weight: bold;
}

/* Button */

.view-button {
    display: block;
    text-align: center;
    text-decoration: none;
    background: #2e7d32;
    color: white;
    padding: 11px;
    border-radius: 7px;
    margin-top: 18px;
    font-weight: bold;
}

/* Empty */

.no-products {
    background: white;
    padding: 45px;
    text-align: center;
    border-radius: 12px;
    color: #777;
}

/* Responsive */

@media (max-width: 900px) {

    .product-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 600px) {

    .header {
        padding: 15px 20px;
    }

    .product-grid {
        grid-template-columns: 1fr;
    }

    .search-box {
        flex-direction: column;
    }

    .search-box button {
        width: 100%;
        height: 45px;
    }

}

</style>

</head>

<body>


<header class="header">

    <div class="logo">
        🌾 KisanConnect
    </div>

<div class="header-links">
    

    <a href="index.php" class="home-link">
         Home
    </a>
</div>


    

</header>


<main class="marketplace">


    <div class="heading">

        <h1>
            KisanConnect Marketplace
        </h1>

        <p>
            Buy fresh agricultural produce directly from verified farmers.
        </p>

    </div>


    <!-- Search -->

    <form
        method="GET"
        action="marketplace.php"
        class="search-box"
    >

        <input
            type="text"
            name="search"
            value="<?php echo htmlspecialchars($search); ?>"
            placeholder="Search for crops..."
        >

        <button type="submit">
            Search
        </button>

    </form>
    <!-- Categories -->

<div class="categories">
    <a href="marketplace.php" class="category">🏠 All Products</a>

    

    <a href="marketplace.php?category=vegetables" class="category">
        🥬 Vegetables
    </a>

    <a href="marketplace.php?category=grains" class="category">
        🌾 Grains
    </a>

    <a href="marketplace.php?category=pulses" class="category">
        🥜 Pulses
    </a>

    <a href="marketplace.php?category=oilseeds" class="category">
        🌻 Oilseeds
    </a>

</div>




    

    <!-- Products -->

    <?php if ($products && $products->num_rows > 0) { ?>

        <div class="product-grid">

            <?php while ($product = $products->fetch_assoc()) { ?>

                <div class="product-card">
                    

                    

                    <h2>
                        <?php
                        echo htmlspecialchars($product["crop_name"]);
                        ?>
                    </h2>


                    <div class="farmer">

<?php

// First use the image uploaded by the farmer
if (!empty($product["image"])) {

    $filename = basename($product["image"]);
    $image = "images/" . $filename;

} else {

    // Fallback images for older products
    $crop = strtolower($product["crop_name"]);

    if (strpos($crop, "tomato") !== false) {
        $image = "images/tomato.jpg";

    } elseif (strpos($crop, "onion") !== false) {
        $image = "images/onion.jpg";

    } elseif (strpos($crop, "carrot") !== false) {
        $image = "images/carrot.jpg";

    } elseif (strpos($crop, "maize") !== false) {
        $image = "images/maize.jpg";

    } elseif (strpos($crop, "paddy") !== false ||
              strpos($crop, "rice") !== false) {
        $image = "images/paddy.jpg";

    } elseif (strpos($crop, "potato") !== false) {
        $image = "images/potato.jpg";

    } elseif (strpos($crop, "chilli") !== false ||
              strpos($crop, "chili") !== false) {
        $image = "images/chilli.jpg";

    } elseif (strpos($crop, "green gram") !== false ||
              strpos($crop, "greengram") !== false) {
        $image = "images/green_gram.jpg";

    } elseif (strpos($crop, "groundnut") !== false) {
        $image = "images/groundnut.jpg";

    } else {
        $image = "images/default.jpg";
    }
}

?>

<img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
     alt="<?php echo htmlspecialchars($product['crop_name']); ?>"
     class="crop-image"
     style="width:100%; height:180px; object-fit:cover; border-radius:10px; margin-bottom:15px;">




                        ✓ Verified Farmer:
                        <?php
                        echo htmlspecialchars($product["full_name"]);
                        ?>

                    </div>


                    <div class="details">

                        <div class="detail">

                            <span>Variety</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $product["variety"] ?: "Standard"
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="detail">

                            <span>Quantity</span>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $product["quantity"]
                                );
                                ?>

                                <?php
                                echo htmlspecialchars(
                                    $product["unit"]
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="detail">

                            <span>Price</span>

                            <span class="price">

                                ₹<?php
                                echo number_format(
                                    $product["price"],
                                    2
                                );
                                ?>

                                / <?php
                                echo htmlspecialchars(
                                    $product["unit"]
                                );
                                ?>

                            </span>

                        </div>

                    </div>


                    <a
                        href="product_details.php?id=<?php echo $product["id"]; ?>"
                        class="view-button"
                    >
                        View Details
                    </a>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="no-products">

            <h2>No products found</h2>

            <p>
                Try another search or add a new product.
            </p>

        </div>

    <?php } ?>


</main>
<script>
if (window.location.search.includes("category=")) {
    history.pushState({ page: "category" }, "", window.location.href);

    window.addEventListener("popstate", function () {
        window.location.href = "marketplace.php";
    });
}
</script>


</body>

</html>