
<?php
require_once "config.php";

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$total = 0;

foreach ($cart as $id => $quantity) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        $total += $product['price'] * $quantity;
    }
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($name && $phone && $address) {
        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, customer_name, phone, address, total)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $name,
            $phone,
            $address,
            $total
        ]);

        unset($_SESSION['cart']);
        $message = "Your order has been placed successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
body>

<header>
    <div class="logo">ALZENO</div>
    <nav><a href="index.php">Home</a></nav>
</header>

<div class="form-container">
    <h2>Checkout</h2>
    <p>Total Amount: ৳<?php echo number_format($total, 2); ?></p>
    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if (!$message): ?>
    <form method="POST">
        <input type="text" name="customer_name" placeholder="Your Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Delivery Address" required></textarea>
        <button type="submit">Place Order</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
