
<?php
require_once "config.php";
require_once "mailer.php";

$message = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check whether OTP verification is pending
$pendingEmail = $_SESSION['pending_verification_email'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrf = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $message = "Invalid request. Please refresh the page.";

    } else {

        $action = $_POST['action'] ?? '';

        // STEP 1: REGISTER AND SEND OTP
        if ($action === 'register') {

            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (strlen($name) < 2 || strlen($name) > 100) {
                $message = "Please enter a valid name.";

            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = "Please enter a valid email address.";

            } elseif (strlen($password) < 8) {
                $message = "Password must be at least 8 characters.";

            } elseif ($password !== $confirmPassword) {
                $message = "Passwords do not match.";

            } else {

                try {
                    $check = $pdo->prepare(
                        "SELECT id, email_verified FROM users WHERE email = ?"
                    );
                    $check->execute([$email]);
                    $existing = $check->fetch(PDO::FETCH_ASSOC);

                    if ($existing && (int)$existing['email_verified'] === 1) {
                        $message = "This email is already registered. Please login.";

                    } else {

                        $otp = (string)random_int(100000, 999999);
                        $expiry = date('Y-m-d H:i:s', time() + 600);

                        $hashedPassword = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        if ($existing) {
                            // Update an existing unverified account
                            $stmt = $pdo->prepare(
                                "UPDATE users
                                 SET name = ?, password = ?,
                                     verification_code = ?,
                                     verification_expires_at = ?
                                 WHERE id = ? AND email_verified = 0"
                            );

                            $stmt->execute([
                                $name,
                                $hashedPassword,
                                $otp,
                                $expiry,
                                $existing['id']
                            ]);

                        } else {
                            // Create a new account
                            $stmt = $pdo->prepare(
                                "INSERT INTO users
                                (name, email, password, email_verified,
                                 verification_code, verification_expires_at)
                                VALUES (?, ?, ?, 0, ?, ?)"
                            );

                            $stmt->execute([
                                $name,
                                $email,
                                $hashedPassword,
                                $otp,
                                $expiry
                            ]);
                        }

                        $subject = "ALZENO Email Verification";

                        $emailMessage = "
                            <h2>Welcome to ALZENO!</h2>
                            <p>Your email verification OTP is:</p>
                            <h1 style='letter-spacing:5px;'>$otp</h1>
                            <p>This OTP will expire in 10 minutes.</p>
                            <p>ALZENO Team</p>
                        ";

                        $sent = sendEmail(
                            $email,
                            $name,
                            $subject,
                            $emailMessage
                        );

                        if ($sent) {
                            $_SESSION['pending_verification_email'] = $email;
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            $pendingEmail = $email;
                            $message = "OTP sent successfully! Check your email.";
                        } else {
                            $message = "OTP email could not be sent. Please try again.";
                        }
                    }

                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $message = "Registration failed. Please try again.";
                }
            }
        }

        // STEP 2: VERIFY OTP AND LOGIN
        elseif ($action === 'verify') {

            $otp = trim($_POST['otp'] ?? '');
            $email = $_SESSION['pending_verification_email'] ?? '';

            if (empty($email)) {
                $message = "Please register first and receive an OTP.";

            } elseif (!preg_match('/^[0-9]{6}$/', $otp)) {
                $message = "Please enter a valid 6-digit OTP.";

            } else {

                $stmt = $pdo->prepare(
                    "SELECT id, name, email, verification_code,
                            verification_expires_at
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
                    $message = "OTP expired. Please register again to get a new OTP.";

                } else {

                    $update = $pdo->prepare(
                        "UPDATE users
                         SET email_verified = 1,
                             verification_code = NULL,
                             verification_expires_at = NULL
                         WHERE id = ?"
                    );

                    $update->execute([$user['id']]);

                    // Automatically login after successful verification
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['role'] = 'customer';

                    unset($_SESSION['pending_verification_email']);

                    header("Location: index.php");
                    exit;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | ALZENO</title>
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

    <h2>Create Account</h2>

    <p>
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <?php if (!empty($pendingEmail)): ?>

        <!-- OTP VERIFICATION FORM -->

        <h3>Verify Your Email</h3>

        <p>
            OTP sent to:
            <strong>
                <?php echo htmlspecialchars($pendingEmail, ENT_QUOTES, 'UTF-8'); ?>
            </strong>
        </p>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="verify">

            <input
                type="text"
                name="otp"
                placeholder="Enter 6-digit OTP"
                maxlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                required
            >

            <button type="submit">Verify OTP & Login</button>

        </form>

    <?php else: ?>

        <!-- REGISTRATION FORM -->

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="register">

            <input
                type="text"
                name="name"
                placeholder="Your Name"
                maxlength="100"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Email Address"
                maxlength="150"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password (minimum 8 characters)"
                minlength="8"
                required
            >

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm Password"
                minlength="8"
                required
            >

            <button type="submit">Register & Send OTP</button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    <?php endif; ?>

</div>

</body>
</html>


