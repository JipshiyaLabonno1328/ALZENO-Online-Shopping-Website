
<?php
require_once "config.php";
require_once "mailer.php";

$message = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pendingEmail = $_SESSION['pending_login_email'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrf = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {

        $message = "Invalid request. Please refresh the page.";

    } else {

        // STEP 1: SEND OTP
        if ($action === 'send_otp' || $action === 'resend_otp') {

            $email = strtolower(trim(
                $action === 'resend_otp'
                    ? ($_SESSION['pending_login_email'] ?? '')
                    : ($_POST['email'] ?? '')
            ));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $message = "Please enter a valid email address.";

            } else {

                try {

                    $stmt = $pdo->prepare(
                        "SELECT id, name, email, role
                         FROM users
                         WHERE email = ?
                         LIMIT 1"
                    );

                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$user) {

                        $message = "This email is not registered. Please register first.";

                    } elseif ($user['role'] !== 'customer') {

                        $message = "Please use the Admin Login page.";

                    } else {

                        $otp = (string)random_int(100000, 999999);
                        $expiry = date('Y-m-d H:i:s', time() + 600);

                        $update = $pdo->prepare(
                            "UPDATE users
                             SET verification_code = ?,
                                 verification_expires_at = ?
                             WHERE id = ?"
                        );

                        $update->execute([
                            $otp,
                            $expiry,
                            $user['id']
                        ]);

                        $subject = "ALZENO Login OTP";

                        $emailMessage = "
                            <h2>ALZENO Login Verification</h2>
                            <p>Your login OTP is:</p>
                            <h1 style='letter-spacing:5px;'>$otp</h1>
                            <p>This OTP will expire in 10 minutes.</p>
                            <p>If you did not request this OTP, please ignore this email.</p>
                            <br>
                            <p>ALZENO Team</p>
                        ";

                        $sent = sendEmail(
                            $email,
                            $user['name'],
                            $subject,
                            $emailMessage
                        );

                        if ($sent) {

                            $_SESSION['pending_login_email'] = $email;
                            $pendingEmail = $email;

                            $message = "OTP sent successfully! Please check your email.";

                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                        } else {

                            $clear = $pdo->prepare(
                                "UPDATE users
                                 SET verification_code = NULL,
                                     verification_expires_at = NULL
                                 WHERE id = ?"
                            );

                            $clear->execute([$user['id']]);

                            $message = "OTP email could not be sent. Please try again.";
                        }
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());
                    $message = "Something went wrong. Please try again.";

                }
            }
        }

        // STEP 2: VERIFY OTP AND LOGIN
        elseif ($action === 'verify_otp') {

            $otp = trim($_POST['otp'] ?? '');
            $email = $_SESSION['pending_login_email'] ?? '';

            if (empty($email)) {

                $message = "Please request an OTP first.";

            } elseif (!preg_match('/^[0-9]{6}$/', $otp)) {

                $message = "Please enter a valid 6-digit OTP.";

            } else {

                try {

                    $stmt = $pdo->prepare(
                        "SELECT id, name, email, role,
                                verification_code,
                                verification_expires_at
                         FROM users
                         WHERE email = ?
                         LIMIT 1"
                    );

                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$user || $user['role'] !== 'customer') {

                        $message = "Customer account not found.";

                    } elseif (
                        empty($user['verification_code']) ||
                        !hash_equals(
                            (string)$user['verification_code'],
                            $otp
                        )
                    ) {

                        $message = "Incorrect OTP. Please try again.";

                    } elseif (
                        empty($user['verification_expires_at']) ||
                        strtotime($user['verification_expires_at']) < time()
                    ) {

                        $message = "OTP expired. Please request a new OTP.";

                    } else {

                        // Verify email and clear OTP
                        $update = $pdo->prepare(
                            "UPDATE users
                             SET email_verified = 1,
                                 verification_code = NULL,
                                 verification_expires_at = NULL
                             WHERE id = ?"
                        );

                        $update->execute([$user['id']]);

                        // Login customer
                        session_regenerate_id(true);

                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['role'] = 'customer';

                        unset($_SESSION['pending_login_email']);

                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                        header("Location: index.php");
                        exit;
                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());
                    $message = "Login failed. Please try again.";

                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Login | ALZENO</title>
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

    <h2>Customer Login</h2>

    <p>
        <?php echo htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        ); ?>
    </p>

    <?php if (!empty($pendingEmail)): ?>

        <!-- OTP BOX -->

        <p>
            OTP sent to:
            <strong>
                <?php echo htmlspecialchars(
                    $pendingEmail,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </strong>
        </p>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="verify_otp">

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

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="resend_otp">

            <button type="submit">Resend OTP</button>

        </form>

    <?php else: ?>

        <!-- EMAIL BOX -->

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action" value="send_otp">

            <input
                type="email"
                name="email"
                placeholder="Enter Your Email Address"
                required
            >

            <button type="submit">Send OTP</button>

        </form>

        <p>
            New customer?
            <a href="register.php">Register</a>
        </p>

    <?php endif; ?>

</div>

</body>
</html>


