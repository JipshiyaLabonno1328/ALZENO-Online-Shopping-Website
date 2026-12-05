<?php

require_once "config.php";

if (
    empty($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: admin_login.php");
    exit;
}

// Verify role against database on every protected request.
$stmt = $pdo->prepare(
    "SELECT role FROM users WHERE id = ? LIMIT 1"
);
$stmt->execute([$_SESSION['user_id']]);
$currentRole = $stmt->fetchColumn();

if ($currentRole !== 'admin') {
    $_SESSION = [];
    session_regenerate_id(true);

    header("Location: admin_login.php");
    exit;
}