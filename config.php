
<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "alzeno_db";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(500),
        category VARCHAR(100)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(150) UNIQUE,
        password VARCHAR(255)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        customer_name VARCHAR(100),
        phone VARCHAR(30),
        address TEXT,
        total DECIMAL(10,2),
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $columns = $pdo->query("SHOW COLUMNS FROM orders")
                   ->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array("customer_name", $columns)) {
        $pdo->exec("ALTER TABLE orders ADD customer_name VARCHAR(100)");
    }

    if (!in_array("phone", $columns)) {
        $pdo->exec("ALTER TABLE orders ADD phone VARCHAR(30)");
    }

    if (!in_array("address", $columns)) {
        $pdo->exec("ALTER TABLE orders ADD address TEXT");
    }

    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

    if ($count == 0) {
        $products = [
            ["Classic Shirt", "Elegant everyday shirt.", 1200, "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=600", "Men"],
            ["Elegant Dress", "Beautiful dress for every occasion.", 2200, "https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=600", "Women"],
            ["Fashion Bag", "Stylish handbag.", 1800, "https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600", "Accessories"],
            ["Casual T-Shirt", "Comfortable casual t-shirt.", 850, "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600", "Men"]
        ];

        $stmt = $pdo->prepare(
            "INSERT INTO products
            (name, description, price, image, category)
            VALUES (?, ?, ?, ?, ?)"
        );

        foreach ($products as $product) {
            $stmt->execute($product);
        }
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
