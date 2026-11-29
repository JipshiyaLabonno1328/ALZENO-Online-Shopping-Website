
<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $password]);

        $message = "Registration successful! Please login.";
    } catch (PDOException $e) {
        $message = "This email may already be registered.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register | ALZENO</title>
    <link rel="stylesheet" href="style.css">
</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

<body>

<header>
    <div class="logo">ALZENO</div>
    <nav><a href="index.php">Home</a></nav>
</header>

<div class="form-container">
    <h2>Create Account</h2>
    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
