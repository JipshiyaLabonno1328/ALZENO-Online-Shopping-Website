
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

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

        <img
            src="images/<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>"
            class="product-image"
        >

        <h2><?php echo htmlspecialchars($product['name']); ?></h2>

        <p><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>

        <h3>৳<?php echo number_format($product['price'], 2); ?></h3>

        <form method="POST">
            <button
                class="action-btn"
                type="submit"
                name="add_to_cart"
            >
                Add to Cart
            </button>
        </form>

    </div>

</section>

</body>
</html>

