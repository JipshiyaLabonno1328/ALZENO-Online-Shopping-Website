
<?php
require_once "config.php";

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart | ALZENO</title>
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
    </nav>
</header>

<section class="categories">
    <h2>My Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
        <a href="products.php" class="shop-btn">Continue Shopping</a>
    <?php else: ?>

        <?php foreach ($cart as $id => $quantity): ?>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) continue;

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            ?>

            <div class="product-card">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>Price: ৳<?php echo $product['price']; ?></p>
                <p>Quantity: <?php echo $quantity; ?></p>
                <p>Subtotal: ৳<?php echo $subtotal; ?></p>
                <a href="cart.php?remove=<?php echo $id; ?>">Remove</a>
            </div>

        <?php endforeach; ?>

        <h2>Total: ৳<?php echo number_format($total, 2); ?></h2>
        <a href="checkout.php" class="shop-btn">Proceed to Checkout</a>

    <?php endif; ?>
</section>

</body>
</html>
