<?php
require_once "admin_auth.php";

$totalProducts = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalOrders = $pdo->query(
    "SELECT COUNT(*) FROM orders"
)->fetchColumn();

$totalCustomers = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'customer'"
)->fetchColumn();

$totalSales = $pdo->query(
    "SELECT COALESCE(SUM(total), 0) FROM orders"
)->fetchColumn();

$orders = $pdo->query(
    "SELECT * FROM orders ORDER BY id DESC LIMIT 10"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">ALZENO ADMIN</div>
    <nav>
        <a href="index.php">Visit Website</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">

    <h2>Welcome, Admin!</h2>

    <h3>Dashboard Overview</h3>

    <p>Total Products: <?php echo $totalProducts; ?></p>

    <p>Total Orders: <?php echo $totalOrders; ?></p>

    <p>Total Customers: <?php echo $totalCustomers; ?></p>

    <p>Total Sales: ৳<?php echo number_format($totalSales, 2); ?></p>

    <h3>Recent Orders</h3>

    <table border="1" cellpadding="10">

        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Total</th>
            <th>Date</th>
        </tr>

        <?php foreach ($orders as $order): ?>

        <tr>
            <td><?php echo (int)$order['id']; ?></td>

            <td>
                <?php echo htmlspecialchars($order['customer_name'] ?? ''); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($order['phone'] ?? ''); ?>
            </td>

            <td>
                ৳<?php echo number_format((float)$order['total'], 2); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($order['order_date']); ?>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>