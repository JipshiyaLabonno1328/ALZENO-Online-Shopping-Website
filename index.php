
<?php
session_start();

$cart_count = isset($_SESSION['cart'])
    ? array_sum($_SESSION['cart'])
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALZENO | Elegance in Every Detail</title>

    <link rel="stylesheet" href="style.css">
</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

<body>

    <!-- Header Section -->
    <header>
        <div class="logo">ALZENO</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Shop</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="cart.php">Cart (<?php echo $cart_count; ?>)</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <p class="subtitle">WELCOME TO ALZENO</p>

            <h1>Elegance in Every Detail</h1>

            <p>
                Discover timeless fashion and beautiful collections
                made for your everyday elegance.
            </p>

            <a href="products.php" class="shop-btn">
                SHOP NOW
            </a>
        </div>

    </section>

    <!-- Categories Section -->
    <section class="categories">

        <h2>Explore Our Collection</h2>

        <p>Find something special for yourself.</p>

        <div class="category-container">

            <div class="category">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600"
                     alt="Women's Fashion">
                <h3>Women's Fashion</h3>
                <a href="products.php">Explore</a>
            </div>

            <div class="category">
                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600"
                     alt="Men's Fashion">
                <h3>Men's Fashion</h3>
                <a href="products.php">Explore</a>
            </div>

            <div class="category">
                <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600"
                     alt="Accessories">
                <h3>Accessories</h3>
                <a href="products.php">Explore</a>
            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <h2>ALZENO</h2>

        <p>Elegance in Every Detail</p>

        <p>&copy; 2026 ALZENO. All Rights Reserved.</p>
    </footer>

</body>
</html>
