
<?php
require_once "config.php";
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shop | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>


<body>

<header>
    <div class="logo">ALZENO</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Shop</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<section class="categories">
    <h2>Our Products</h2>
    <p>Explore our latest collection.</p>

    <div class="product-container">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
            <img
src="images/<?php echo htmlspecialchars($product['image']); ?>"
alt="<?php echo htmlspecialchars($product['name']); ?>"
class="product-image">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>৳<?php echo number_format($product['price'], 2); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>">View Details</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

</body>
</html>
