
<?php
session_start();

$cart_count = isset($_SESSION['cart'])
    ? array_sum($_SESSION['cart'])
    : 0;

$isLoggedIn = !empty($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALZENO | Elegance in Every Details</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

    <!-- HEADER -->
    <header class="main-header">

        <a href="index.php" class="logo">
            ALZENO<span>.</span>
        </a>

        <nav class="main-nav">
            <a href="index.php" class="active">Home</a>
            <a href="products.php">Shop</a>
            <a href="#categories">Collections</a>

            <?php if ($isLoggedIn): ?>

                <span class="welcome-user">
                    Hi, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>
                </span>

                <a href="my_orders.php">My Orders</a>
                <a href="logout.php">Logout</a>

            <?php else: ?>

                <a href="login.php">Login</a>
                <a href="register.php">Register</a>

            <?php endif; ?>

            <a href="cart.php" class="cart-link">
                Cart (<?php echo (int)$cart_count; ?>)
            </a>
        </nav>

    </header>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <p class="hero-subtitle">
                DISCOVER THE ART OF ELEGANCE
            </p>

            <h1>
                Elegance in<br>
                Every Detail.
            </h1>

            <p class="hero-description">
                Discover timeless fashion and beautiful collections
                carefully selected to make every moment special.
            </p>

            <a href="products.php" class="shop-btn">
                EXPLORE COLLECTION
                <span>→</span>
            </a>

            <p class="hero-note">
                SIMPLE. TIMELESS. ELEGANT.
            </p>

        </div>

    </section>


    <!-- BRAND INTRODUCTION -->
    <section class="brand-intro">

        <p class="section-subtitle">WELCOME TO ALZENO</p>

        <h2>
            A little elegance<br>
            goes a long way.
        </h2>

        <p>
            At ALZENO, we believe that true style lives in the details.
            Explore our collections and find something that feels
            uniquely yours.
        </p>

    </section>


    <!-- CATEGORIES -->
    <section class="categories" id="categories">

        <div class="section-heading">

            <p class="section-subtitle">OUR COLLECTIONS</p>

            <h2>Explore Our Collection</h2>

            <p>
                Discover something special for every style.
            </p>

        </div>


        <div class="category-container">

            <a href="products.php?category=Women's%20Fashion"
               class="category">

                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=700"
                        alt="Women's Fashion"
                    >
                </div>

                <div class="category-info">
                    <h3>Women's Fashion</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <a href="products.php?category=Men's%20Fashion"
               class="category">

                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=700"
                        alt="Men's Fashion"
                    >
                </div>

                <div class="category-info">
                    <h3>Men's Fashion</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>


            <a href="products.php?category=Accessories"
               class="category">

                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=700"
                        alt="Fashion Accessories"
                    >
                </div>

                <div class="category-info">
                    <h3>Accessories</h3>
                    <span>EXPLORE COLLECTION →</span>
                </div>

            </a>

        </div>

    </section>


    <!-- BRAND PROMISE -->
    <section class="brand-promise">

        <div>
            <span>01</span>
            <h3>Timeless Style</h3>
            <p>Beautiful choices for every occasion.</p>
        </div>

        <div>
            <span>02</span>
            <h3>Carefully Selected</h3>
            <p>Collections chosen with attention to detail.</p>
        </div>

        <div>
            <span>03</span>
            <h3>Made for You</h3>
            <p>Find your own style with ALZENO.</p>
        </div>

    </section>


    <!-- CALL TO ACTION -->
    <section class="collection-banner">

        <p>YOUR STYLE, YOUR STORY</p>

        <h2>Find Your Everyday Elegance.</h2>

        <a href="products.php" class="shop-btn">
            SHOP THE COLLECTION →
        </a>

    </section>


    <!-- FOOTER -->
    <footer class="main-footer">

        <div class="footer-content">

            <div class="footer-brand">
                <h2>ALZENO<span>.</span></h2>

                <p>Elegance in Every Detail</p>

                <p class="footer-description">
                    Discover timeless style and elegance with ALZENO.
                </p>
            </div>


            <div class="footer-links">
                <h3>Explore</h3>

                <a href="index.php">Home</a>
                <a href="products.php">Shop</a>
                <a href="cart.php">Shopping Cart</a>
            </div>


            <div class="footer-links">
                <h3>Customer</h3>

                <a href="login.php">My Account</a>
                <a href="my_orders.php">My Orders</a>
                <a href="register.php">Create Account</a>
            </div>


            <!-- ADMINISTRATION -->
            <div class="footer-links">
                <h3>Administration</h3>

                <a href="admin_login.php">Admin Login</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; 2026 ALZENO. All Rights Reserved.
            </p>

            <p>Elegance in Every Detail.</p>
        </div>

    </footer>

</body>
</html>


