
<?php
require_once "config.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found!");
}

if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Details | ALZENO</title>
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
    <div class="product-card">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <h3>৳<?php echo number_format($product['price'], 2); ?></h3>

        <form method="POST">
            <button class="action-btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
        </form>
    </div>
</section>

</body>
</html>
