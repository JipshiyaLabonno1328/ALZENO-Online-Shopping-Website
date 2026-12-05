
<?php
require_once "config.php";

$category = isset($_GET['category'])
    ? trim($_GET['category'])
    : '';

if ($category != '') {

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE category = ? ORDER BY id DESC"
    );

    $stmt->execute([$category]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {

    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALZENO | Products</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <div class="logo">ALZENO</div>

    <nav>
        <a href="index.php">Home</a>

        <a href="products.php">All Products</a>

        <a href="products.php?category=Men%27s%20Fashion">
            Men's Fashion
        </a>

        <a href="products.php?category=Women%27s%20Fashion">
            Women's Fashion
        </a>

        <a href="products.php?category=Accessories">
            Accessories
        </a>

        <a href="cart.php">Cart</a>
    </nav>

</header>

<section class="products-section">

    <h1>
        <?php
        echo $category != ''
            ? htmlspecialchars($category)
            : 'Our Products';
        ?>
    </h1>

    <p>Explore our latest collection.</p>

    <div class="product-container">

        <?php if (count($products) > 0): ?>

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <img
                        src="images/<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                        class="product-image"
                    >

                    <h3>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>

                    <p>
                        ৳<?php echo number_format($product['price'], 2); ?>
                    </p>

                    <a href="product.php?id=<?php echo (int)$product['id']; ?>">
                        View Details
                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <h3>No products found in this category.</h3>

        <?php endif; ?>

    </div>

</section>

</body>
</html>
