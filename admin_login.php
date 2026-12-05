
<?php
require_once "config.php";

$message = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $message = "Invalid request. Refresh the page.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if (
            $admin &&
            $admin['role'] === 'admin' &&
            password_verify($password, $admin['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_email'] = $admin['email'];
            $_SESSION['role'] = 'admin';

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header("Location: admin_dashboard.php");
            exit;

        } else {
            $message = "Invalid admin email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | ALZENO</title>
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

    <h2>Admin Login</h2>

    <p>
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
        >

        <input
            type="email"
            name="email"
            placeholder="Admin Email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Admin Password"
            required
        >

        <button type="submit">Login as Admin</button>

    </form>

</div>

</body>
</html>
