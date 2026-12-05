
<?php
require_once "config.php";

// Customer login check
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Verify customer role
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

$role = $stmt->fetchColumn();

if ($role !== 'customer') {
    header("Location: login.php");
    exit;
}

// Get only this customer's orders
$stmt = $pdo->prepare(
    "SELECT id, customer_name, total, order_date
     FROM orders
     WHERE user_id = ?
     ORDER BY id DESC"
);

$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">ALZENO</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">

    <h2>My Orders</h2>

    <?php if (empty($orders)): ?>

        <p>You have not placed any orders yet.</p>
        <a href="index.php">Start Shopping</a>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0"
               style="width:100%; border-collapse:collapse;">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Order Date</th>
                    <th>Invoice</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($orders as $order): ?>

                    <tr>
                        <td>
                            #<?php echo (int)$order['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($order['customer_name']); ?>
                        </td>

                        <td>
                            ৳<?php echo number_format((float)$order['total'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($order['order_date']); ?>
                        </td>

                        <td>
                            <a href="invoice_download.php?order_id=<?php echo (int)$order['id']; ?>">
                                Download Invoice
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</div>

</body>
</html>
