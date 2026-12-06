
<?php

require_once "config.php";
require_once "admin_auth.php";

// Get order ID
$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId) {
    exit("Invalid order ID.");
}

// Check whether order exists
$stmt = $pdo->prepare(
    "SELECT id FROM orders WHERE id = ? LIMIT 1"
);

$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    exit("Order not found.");
}

// Find invoice PDF
$pdfPath = __DIR__ . "/invoices/ALZENO-Order-" . $orderId . ".pdf";

if (!is_file($pdfPath)) {
    exit("Invoice PDF not found.");
}

// Download PDF
header("Content-Type: application/pdf");
header(
    'Content-Disposition: attachment; filename="ALZENO-Order-' .
    $orderId . '.pdf"'
);
header("Content-Length: " . filesize($pdfPath));

readfile($pdfPath);
exit;

?>
