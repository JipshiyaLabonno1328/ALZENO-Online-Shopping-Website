
<?php

require_once "config.php";
require_once "admin_auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get total customers
$totalCustomers = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'customer'
")->fetchColumn();

// Get all customers
$stmt = $pdo->query("
    SELECT id, name, email, email_verified
    FROM users
    WHERE role = 'customer'
    ORDER BY id DESC
");

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ALZENO | View Customers</title>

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

.logo span {
    color: #b18a62;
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
    font-size: 30px;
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
    border-radius: 5px;
    text-decoration: none;
    margin-bottom: 25px;
}

.back:hover {
    background: #4b2c25;
}

.stats {
    background: #fffdf9;
    border: 1px solid #eadfd2;
    border-radius: 9px;
    padding: 25px;
    margin-bottom: 30px;
}

.stats p {
    color: #88766c;
    margin-bottom: 10px;
}

.stats h2 {
    font-size: 30px;
    color: #6b4035;
}

.search-box {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddcfc2;
    border-radius: 5px;
    font-size: 15px;
    margin-bottom: 20px;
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
    min-width: 650px;
}

th, td {
    padding: 16px;
    text-align: left;
    border-bottom: 1px solid #eee5dc;
}

th {
    background: #f1e9df;
    color: #54352d;
}

tr:hover {
    background: #faf5ee;
}

.verified {
    color: #287a42;
    background: #e7f4e9;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.unverified {
    color: #a15a23;
    background: #fff0dc;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #88766c;
}

footer {
    text-align: center;
    padding: 25px;
    margin-top: 40px;
    color: #88766c;
}

@media(max-width: 600px) {
    .container {
        width: 94%;
    }

    header {
        padding: 18px 4%;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">
        AL<span>ZE</span>NO
    </div>

    <a href="logout.php">Logout</a>

</header>


<main class="container">

    <h1>View Customers</h1>

    <p class="subtitle">
        Manage and view registered ALZENO customers.
    </p>

    <a href="admin_dashboard.php" class="back">
        ← Back to Dashboard
    </a>


    <!-- CUSTOMER STATISTICS -->

    <section class="stats">

        <p>Total Registered Customers</p>

        <h2>
            <?= number_format((int)$totalCustomers) ?>
        </h2>

    </section>


    <!-- SEARCH CUSTOMER -->

    <input
        type="text"
        id="customerSearch"
        class="search-box"
        placeholder="Search by customer name, email or ID..."
    >


    <!-- CUSTOMER TABLE -->

    <div class="table-wrapper">

        <table id="customerTable">

            <thead>

                <tr>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Email Address</th>
                    <th>Email Status</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($customers)): ?>

                    <?php foreach ($customers as $customer): ?>

                        <tr>

                            <td>
                                #<?= (int)$customer['id'] ?>
                            </td>

                            <td>
                                <?= h($customer['name']) ?>
                            </td>

                            <td>
                                <?= h($customer['email']) ?>
                            </td>

                            <td>

                                <?php if ((int)$customer['email_verified'] === 1): ?>

                                    <span class="verified">
                                        Verified
                                    </span>

                                <?php else: ?>

                                    <span class="unverified">
                                        Not Verified
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">
                            No customers registered yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>


<footer>

    © 2026 ALZENO. All Rights Reserved.

    <p>Elegance in Every Detail.</p>

</footer>


<!-- CUSTOMER SEARCH SCRIPT -->

<script>

document.getElementById("customerSearch").addEventListener("keyup", function() {

    let searchValue = this.value.toLowerCase();

    let rows = document.querySelectorAll("#customerTable tbody tr");

    rows.forEach(function(row) {

        let rowText = row.innerText.toLowerCase();

        row.style.display = rowText.includes(searchValue)
            ? ""
            : "none";

    });

});

</script>

</body>
</html>
