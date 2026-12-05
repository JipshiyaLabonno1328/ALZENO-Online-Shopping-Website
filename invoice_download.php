
<?php
require_once "config.php";

// Customer login check
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check customer role
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

if ($stmt->fetchColumn() !== 'customer') {
    http_response_code(403);
    exit("Access denied.");
}

// Validate order ID
$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1) {
    http_response_code(400);
    exit("Invalid order ID.");
}

// Check that this order belongs to the logged-in customer
$stmt = $pdo->prepare(
    "SELECT id FROM orders WHERE id = ? AND user_id = ? LIMIT 1"
);

$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    exit("Order not found.");
}

// Locate invoice PDF
$pdfPath = __DIR__ . '/invoices/ALZENO-Order-' . $orderId . '.pdf';

if (!is_file($pdfPath) || !is_readable($pdfPath)) {
    http_response_code(404);
    exit("Invoice PDF not found.");
}

// Download PDF
header('Content-Type: application/pdf');
header(
    'Content-Disposition: attachment; filename="ALZENO-Order-' . $orderId . '.pdf"'
);
header('Content-Length: ' . filesize($pdfPath));
header('X-Content-Type-Options: nosniff');

readfile($pdfPath);
exit;
