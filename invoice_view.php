
<?php
require_once "config.php";

// Customer login check
if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Please login first.");
}

// Verify customer account
$stmt = $pdo->prepare(
    "SELECT id, role, email_verified
     FROM users WHERE id = ? LIMIT 1"
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    !$user ||
    $user['role'] !== 'customer' ||
    (int)$user['email_verified'] !== 1
) {
    http_response_code(403);
    exit("Access denied.");
}

// Get order ID
$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1) {
    http_response_code(400);
    exit("Invalid order ID.");
}

// Check order ownership
$stmt = $pdo->prepare(
    "SELECT id FROM orders
     WHERE id = ? AND user_id = ? LIMIT 1"
);
$stmt->execute([$orderId, $user['id']]);

if (!$stmt->fetch()) {
    http_response_code(404);
    exit("Order not found.");
}

// Find invoice PDF
$pdfPath = __DIR__ . '/invoices/ALZENO-Order-' . $orderId . '.pdf';

if (!is_file($pdfPath)) {
    http_response_code(404);
    exit("Invoice PDF not found.");
}

// Display PDF inside browser
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="ALZENO-Order-' . $orderId . '.pdf"');
header('Content-Length: ' . filesize($pdfPath));

readfile($pdfPath);
exit;

