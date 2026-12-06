
<?php
require_once "config.php";
require_once "admin_auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Dashboard statistics
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalSales = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders")->fetchColumn();

// Recent orders
$stmt = $pdo->query("
    SELECT id, customer_name, phone, total
    FROM orders
    ORDER BY id DESC
    LIMIT 10
");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ALZENO | Admin Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #faf8f4;
    color: #302321;
}

header {
    background: #fffdf9;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eadfd2;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    letter-spacing: 3px;
    color: #6b4035;
}

.logo span {
    color: #b18a62;
}

header a {
    color: #6b4035;
    text-decoration: none;
    font-weight: bold;
}

.container {
    width: 86%;
    margin: 40px auto;
}

h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.subtitle {
    color: #88766c;
    margin-bottom: 30px;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 30px;
}

.actions a {
    background: #6b4035;
    color: white;
    padding: 12px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
}

.actions a:hover {
    background: #4b2c25;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

.card {
    background: #fffdf9;
    padding: 25px;
    border: 1px solid #eadfd2;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(50, 30, 20, 0.04);
}

.card p {
    color: #88766c;
    font-size: 14px;
    margin-bottom: 12px;
}

.card h2 {
    color: #6b4035;
    font-size: 27px;
}

.section-title {
    margin-bottom: 18px;
    font-size: 22px;
}

.table-wrapper {
    overflow-x: auto;
    background: #fffdf9;
    border: 1px solid #eadfd2;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee5dc;
}

th {
    background: #f1e9df;
    color: #54352d;
}

.empty {
    padding: 25px;
    text-align: center;
    color: #88766c;
}

footer {
    text-align: center;
    padding: 25px;
    color: #88766c;
    margin-top: 40px;
}

@media (max-width: 900px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 550px) {
    .container {
        width: 92%;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    header {
        padding: 18px 4%;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">AL<span>ZE</span>NO</div>
    <a href="logout.php">Logout</a>
</header>

<main class="container">

    <h1>Admin Dashboard</h1>
    <p class="subtitle">Welcome to ALZENO Administration Panel.</p>

    <div class="actions">
        <a href="admin_orders.php">Manage Orders</a>
        <a href="admin_products.php">Manage Products</a>
        <a href="admin_customers.php">View Customers</a>
        <a href="index.php">Visit Website</a>
    </div>

    <section class="stats">

        <div class="card">
            <p>Total Products</p>
            <h2><?= number_format((int)$totalProducts) ?></h2>
        </div>

        <div class="card">
            <p>Total Orders</p>
            <h2><?= number_format((int)$totalOrders) ?></h2>
        </div>

        <div class="card">
            <p>Total Customers</p>
            <h2><?= number_format((int)$totalCustomers) ?></h2>
        </div>

        <div class="card">
            <p>Total Sales</p>
            <h2>৳<?= number_format((float)$totalSales, 2) ?></h2>
        </div>

    </section>

    <h2 class="section-title">Recent Orders</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Total Amount</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($recentOrders)): ?>

                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($order['id']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                        <td>৳<?= number_format((float)$order['total'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">No orders found.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

<footer>
    © <?= date("Y") ?> ALZENO. Elegance in Every Detail.
</footer>

</body>
</html>
