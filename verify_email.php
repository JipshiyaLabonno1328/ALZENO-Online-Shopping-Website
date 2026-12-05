
<?php
require_once "config.php";

$message = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $otp = trim($_POST['otp'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
        $message = "Invalid request. Please refresh the page.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";

    } elseif (!preg_match('/^[0-9]{6}$/', $otp)) {
        $message = "Please enter a valid 6-digit OTP.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, verification_code, verification_expires_at
             FROM users
             WHERE email = ? AND email_verified = 0"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = "Account not found or already verified.";

        } elseif ($user['verification_code'] !== $otp) {
            $message = "Incorrect OTP. Please try again.";

        } elseif (
            empty($user['verification_expires_at']) ||
            strtotime($user['verification_expires_at']) < time()
        ) {
            $message = "OTP has expired. Please register again or request a new OTP.";

        } else {

            $update = $pdo->prepare(
                "UPDATE users
                 SET email_verified = 1,
                     verification_code = NULL,
                     verification_expires_at = NULL
                 WHERE id = ?"
            );

            $update->execute([$user['id']]);

            $message = "Email verified successfully! You can now login.";

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Email | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">ALZENO</div>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<div class="form-container">

    <h2>Verify Your Email</h2>

    <p>
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
        >

        <input
            type="email"
            name="email"
            placeholder="Your Email Address"
            required
        >

        <input
            type="text"
            name="otp"
            placeholder="Enter 6-digit OTP"
            maxlength="6"
            inputmode="numeric"
            pattern="[0-9]{6}"
            required
        >

        <button type="submit">Verify Email</button>

    </form>

    <p>
        <a href="login.php">Go to Login</a>
    </p>

</div>

</body>
</html>
