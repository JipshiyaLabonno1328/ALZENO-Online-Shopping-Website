
<?php
require_once "config.php";
require_once "admin_auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fetch all orders without status column
$stmt = $pdo->query("
    SELECT id, customer_name, phone, address, total
    FROM orders
    ORDER BY id DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ALZENO | Manage Orders</title>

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
    padding: 22px 7%;
    border-bottom: 1px solid #eadfd2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    letter-spacing: 3px;
    color: #6b4035;
}

header a {
    color: #6b4035;
    text-decoration: none;
    font-weight: bold;
}

.container {
    width: 90%;
    margin: 40px auto;
}

h1 {
    margin-bottom: 10px;
}

.subtitle {
    color: #88766c;
    margin-bottom: 25px;
}

.back {
    display: inline-block;
    background: #6b4035;
    color: white;
    padding: 11px 18px;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 25px;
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
    min-width: 800px;
}

th, td {
    padding: 15px;
    border-bottom: 1px solid #eee5dc;
    text-align: left;
}

th {
    background: #f1e9df;
    color: #54352d;
}

.download {
    display: inline-block;
    background: #6b4035;
    color: white;
    padding: 9px 13px;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
}

.download:hover {
    background: #4b2c25;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #88766c;
}
</style>
</head>

<body>

<header>
    <div class="logo">ALZENO</div>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <h1>Manage Orders</h1>
    <p class="subtitle">
        View customer orders and download invoice PDFs.
    </p>

    <a href="admin_dashboard.php" class="back">
        Back to Dashboard
    </a>

    <div class="table-wrapper">
        <table>

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Invoice</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($orders)): ?>

                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= (int)$order['id'] ?></td>

                    <td>
                        <?= htmlspecialchars($order['customer_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['phone']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['address']) ?>
                    </td>

                    <td>
                        ৳<?= number_format((float)$order['total'], 2) ?>
                    </td>

                    <td>
                        <a class="download"
                           href="admin_invoice_download.php?order_id=<?= (int)$order['id'] ?>">
                           Download PDF
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6" class="empty">
                        No orders found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>

