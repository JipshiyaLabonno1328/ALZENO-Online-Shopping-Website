
<?php

require_once "config.php";
require_once "mailer.php";
require_once __DIR__ . "/vendor/autoload.php";

// 1. Customer login and verification check
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userStmt = $pdo->prepare(
    "SELECT id, name, email, role, email_verified
     FROM users
     WHERE id = ?
     LIMIT 1"
);

$userStmt->execute([$_SESSION['user_id']]);
$customer = $userStmt->fetch(PDO::FETCH_ASSOC);

if (
    !$customer ||
    $customer['role'] !== 'customer' ||
    (int)$customer['email_verified'] !== 1
) {
    header("Location: login.php");
    exit;
}

// 2. CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. Check cart
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

// 4. Get products from database
function getCartItems($pdo, $cart)
{
    $items = [];
    $total = 0;

    foreach ($cart as $id => $quantity) {

        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

        if (!$id || !$quantity || $quantity < 1) {
            continue;
        }

        $stmt = $pdo->prepare(
            "SELECT id, name, price
             FROM products
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {

            $price = (float)$product['price'];
            $subtotal = $price * $quantity;

            $items[] = [
                'product_id' => (int)$product['id'],
                'name' => $product['name'],
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];

            $total += $subtotal;
        }
    }

    return [$items, round($total, 2)];
}

[$items, $total] = getCartItems($pdo, $cart);

if (empty($items)) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

$message = "";
$emailStatus = "";
$orderPlaced = false;
$pdfPath = null;
$orderId = null;

// 5. Place order
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $message = "Invalid request. Please refresh the page.";

    } elseif (
        $name === "" ||
        $phone === "" ||
        $address === "" ||
        empty($items)
    ) {

        $message = "Please fill in all information correctly.";

    } else {

        try {

            // 6. Save order and order items together
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO orders
                (user_id, customer_name, phone, address, total)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $customer['id'],
                $name,
                $phone,
                $address,
                $total
            ]);

            $orderId = $pdo->lastInsertId();

            // Insert products into order_items
            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items
                (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)"
            );

            foreach ($items as $item) {

                $itemStmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }

            // Save database changes
            $pdo->commit();

            $orderPlaced = true;

            // Clear cart after successful order
            unset($_SESSION['cart']);

            // Generate new CSRF token
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log("ALZENO DATABASE ERROR: " . $e->getMessage());

            $message = "Order could not be saved. Please try again.";
        }
    }
}

// 7. Generate PDF and send emails
if ($orderPlaced) {

    try {

        $invoiceFolder = __DIR__ . '/invoices';

        if (!is_dir($invoiceFolder)) {

            if (!mkdir($invoiceFolder, 0775, true)) {
                throw new Exception("Invoice folder could not be created.");
            }
        }

        $pdfPath = $invoiceFolder . '/ALZENO-Order-' . $orderId . '.pdf';

        // Product rows
        $productRows = "";

        foreach ($items as $item) {

            $productName = htmlspecialchars(
                $item['name'],
                ENT_QUOTES,
                'UTF-8'
            );

            $productRows .= "
                <tr>
                    <td>$productName</td>
                    <td>{$item['quantity']}</td>
                    <td>BDT " . number_format($item['price'], 2) . "</td>
                    <td>BDT " . number_format($item['subtotal'], 2) . "</td>
                </tr>
            ";
        }

        // Customer information
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

        $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

        $safeAddress = nl2br(
            htmlspecialchars($address, ENT_QUOTES, 'UTF-8')
        );

        $safeEmail = htmlspecialchars(
            $customer['email'],
            ENT_QUOTES,
            'UTF-8'
        );

        // Invoice design
        $invoiceHTML = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>

            <style>
                body {
                    font-family: DejaVu Sans, sans-serif;
                    color: #333;
                    padding: 25px;
                }

                .header {
                    text-align: center;
                    color: #801f32;
                    border-bottom: 2px solid #801f32;
                    padding-bottom: 15px;
                }

                .header h1 {
                    font-size: 35px;
                    letter-spacing: 4px;
                }

                .details {
                    margin-top: 25px;
                    line-height: 2;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 25px;
                }

                th {
                    background: #801f32;
                    color: white;
                }

                th, td {
                    border: 1px solid #ddd;
                    padding: 10px;
                    text-align: left;
                }

                .total {
                    text-align: right;
                    font-size: 18px;
                    color: #801f32;
                    margin-top: 25px;
                }

                .footer {
                    text-align: center;
                    margin-top: 50px;
                    color: #777;
                }
            </style>
        </head>

        <body>

            <div class='header'>
                <h1>ALZENO</h1>
                <h3>ORDER INVOICE</h3>
                <p>Elegance in Every Detail</p>
            </div>

            <div class='details'>
                <strong>Order ID:</strong> #$orderId<br>
                <strong>Order Date:</strong> " . date('d M Y, h:i A') . "<br>
                <strong>Customer:</strong> $safeName<br>
                <strong>Email:</strong> $safeEmail<br>
                <strong>Phone:</strong> $safePhone<br>
                <strong>Address:</strong> $safeAddress
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    $productRows
                </tbody>
            </table>

            <div class='total'>
                <strong>
                    Total Amount: BDT " . number_format($total, 2) . "
                </strong>
            </div>

            <div class='footer'>
                <h3>Thank You for Shopping with ALZENO!</h3>
                <p>Elegance in Every Detail</p>
            </div>

        </body>
        </html>
        ";

        // Create PDF
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);

        $dompdf->loadHtml($invoiceHTML);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfContent = $dompdf->output();

        // Save PDF locally
        if (file_put_contents($pdfPath, $pdfContent) === false) {
            throw new Exception("PDF file could not be saved.");
        }

        // 8. Send notification to Admin WITHOUT PDF attachment
        $adminSent = false;

        try {

            $adminMessage = "
                <h2>New ALZENO Order Received!</h2>

                <p><strong>Order ID:</strong> #$orderId</p>
                <p><strong>Customer:</strong> $safeName</p>
                <p><strong>Email:</strong> $safeEmail</p>
                <p><strong>Phone:</strong> $safePhone</p>
                <p><strong>Address:</strong> $safeAddress</p>

                <p><strong>Total Amount:</strong> BDT " .
                number_format($total, 2) . "</p>

                <p>Please log in to your ALZENO Admin Dashboard
                to manage this order and view its invoice.</p>
            ";

            $adminSent = sendEmail(
                'jipshiya@gmail.com',
                'ALZENO Admin',
                'New Order Notification - #' . $orderId,
                $adminMessage
            );

        } catch (Throwable $e) {

            error_log("ALZENO ADMIN EMAIL ERROR: " . $e->getMessage());
        }

        // 9. Send invoice PDF to Customer
        $customerSent = false;

        if (!empty($customer['email'])) {

            try {

                $customerSent = sendEmail(
                    $customer['email'],
                    $name,
                    'Your ALZENO Order Invoice - #' . $orderId,
                    '<p>Thank you for shopping with ALZENO! Your invoice is attached.</p>',
                    $pdfPath
                );

            } catch (Throwable $e) {

                error_log("ALZENO CUSTOMER EMAIL ERROR: " . $e->getMessage());
            }
        }

        // 10. Email status
        if ($adminSent && $customerSent) {

            $emailStatus = "Admin notification sent and customer invoice emailed successfully!";

        } elseif ($adminSent) {

            $emailStatus = "Admin notification sent. Customer invoice email failed.";

        } elseif ($customerSent) {

            $emailStatus = "Customer invoice sent. Admin notification failed.";

        } else {

            $emailStatus = "Order saved, but email sending failed. Please check mailer settings.";
        }

    } catch (Throwable $e) {

        error_log("ALZENO PDF ERROR: " . $e->getMessage());

        $emailStatus = "Order saved successfully, but invoice PDF could not be generated.";
    }

    $message = "Your order has been placed successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | ALZENO</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

<header>
    <div class="logo">ALZENO</div>

    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<div class="form-container">

    <h2>Checkout</h2>

    <p>
        Total Amount:
        ৳<?php echo number_format($total, 2); ?>
    </p>

    <p>
        <?php
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        ?>
    </p>

    <p>
        <?php
        echo htmlspecialchars($emailStatus, ENT_QUOTES, 'UTF-8');
        ?>
    </p>

    <?php if ($orderPlaced && !empty($pdfPath) && is_file($pdfPath)): ?>

        <h3>Your ALZENO Invoice</h3>

        <iframe
            src="invoice_view.php?order_id=<?php echo (int)$orderId; ?>"
            width="100%"
            height="700"
            style="border: 1px solid #ddd; border-radius: 8px;"
            title="ALZENO Order Invoice">
        </iframe>

        <p>
            <a href="invoice_download.php?order_id=<?php echo (int)$orderId; ?>">
                Download Invoice
            </a>
        </p>

    <?php endif; ?>

    <?php if (!$orderPlaced): ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <input
                type="text"
                name="customer_name"
                placeholder="Your Name"
                value="<?php echo htmlspecialchars($_POST['customer_name'] ?? $customer['name'], ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

            <input
                type="text"
                name="phone"
                placeholder="Phone Number"
                value="<?php echo htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

            <textarea
                name="address"
                placeholder="Delivery Address"
                required
            ><?php echo htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">
                Place Order
            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>




