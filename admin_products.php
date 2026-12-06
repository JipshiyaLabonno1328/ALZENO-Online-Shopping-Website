
<?php
require_once "config.php";
require_once "admin_auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$message = "";
$error = "";
$editProduct = null;

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['admin_csrf'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please refresh the page.";
    } else {

        $action = $_POST['action'] ?? '';

        try {

            // ADD PRODUCT
            if ($action === "add") {

                $name = trim($_POST['name'] ?? '');
                $category = trim($_POST['category'] ?? '');
                $price = $_POST['price'] ?? '';
                $description = trim($_POST['description'] ?? '');
                $image = trim($_POST['image'] ?? '');

                if ($name === '' || !is_numeric($price) || $price < 0) {
                    throw new Exception("Enter a valid product name and price.");
                }

                $stmt = $pdo->prepare("
                    INSERT INTO products
                    (name, category, price, description, image)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $category ?: null,
                    $price,
                    $description ?: null,
                    $image ?: null
                ]);

                $message = "Product added successfully!";
            }

            // UPDATE PRODUCT
            elseif ($action === "update") {

                $id = filter_var(
                    $_POST['id'] ?? '',
                    FILTER_VALIDATE_INT
                );

                $name = trim($_POST['name'] ?? '');
                $category = trim($_POST['category'] ?? '');
                $price = $_POST['price'] ?? '';
                $description = trim($_POST['description'] ?? '');
                $image = trim($_POST['image'] ?? '');

                if (!$id || $name === '' || !is_numeric($price) || $price < 0) {
                    throw new Exception("Enter valid product information.");
                }

                $stmt = $pdo->prepare("
                    UPDATE products
                    SET name = ?, category = ?, price = ?,
                        description = ?, image = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $name,
                    $category ?: null,
                    $price,
                    $description ?: null,
                    $image ?: null,
                    $id
                ]);

                $message = "Product updated successfully!";
            }

            // DELETE PRODUCT
            elseif ($action === "delete") {

                $id = filter_var(
                    $_POST['id'] ?? '',
                    FILTER_VALIDATE_INT
                );

                if (!$id) {
                    throw new Exception("Invalid product ID.");
                }

                $stmt = $pdo->prepare(
                    "DELETE FROM products WHERE id = ?"
                );

                $stmt->execute([$id]);

                $message = "Product deleted successfully!";
            }

        } catch (Throwable $e) {
            $error = ($e instanceof PDOException)
                ? "Could not complete the action. Check whether this product is used in an order."
                : $e->getMessage();
        }
    }
}

// GET PRODUCT FOR EDITING
if (isset($_GET['edit'])) {

    $editId = filter_input(
        INPUT_GET,
        'edit',
        FILTER_VALIDATE_INT
    );

    if ($editId) {
        $stmt = $pdo->prepare(
            "SELECT * FROM products WHERE id = ?"
        );

        $stmt->execute([$editId]);
        $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// GET ALL PRODUCTS
$stmt = $pdo->query(
    "SELECT * FROM products ORDER BY id DESC"
);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ALZENO | Manage Products</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #faf8f4;
    color: #302321;
}

header {
    background: #fffdf9;
    padding: 22px 7%;
    border-bottom: 1px solid #eadfd2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    letter-spacing: 3px;
    color: #6b4035;
}

header a {
    text-decoration: none;
    color: #6b4035;
    font-weight: bold;
}

.container {
    width: 90%;
    margin: 40px auto;
}

h1 {
    margin-bottom: 10px;
}

.subtitle {
    color: #88766c;
    margin-bottom: 25px;
}

.back {
    display: inline-block;
    background: #6b4035;
    color: white;
    padding: 11px 18px;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 25px;
}

.panel {
    background: #fffdf9;
    padding: 25px;
    border: 1px solid #eadfd2;
    border-radius: 9px;
    margin-bottom: 35px;
}

.panel h2 {
    margin-bottom: 20px;
    color: #6b4035;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    font-weight: bold;
    font-size: 14px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddcfc2;
    border-radius: 5px;
    font-size: 14px;
    font-family: Arial, sans-serif;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

.btn {
    border: none;
    background: #6b4035;
    color: white;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn:hover {
    background: #4b2c25;
}

.cancel {
    background: #88766c;
    margin-left: 8px;
}

.message {
    background: #e8f5e9;
    color: #256b35;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.error {
    background: #fdeaea;
    color: #a32626;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.table-wrapper {
    overflow-x: auto;
    background: #fffdf9;
    border: 1px solid #eadfd2;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #eee5dc;
    text-align: left;
}

th {
    background: #f1e9df;
    color: #54352d;
}

.product-img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 5px;
}

.edit-btn {
    background: #9b784f;
}

.delete-btn {
    background: #a33d32;
}

.inline-form {
    display: inline-block;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #88766c;
}

@media(max-width: 650px) {
    .container {
        width: 94%;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }
}
</style>

</head>

<body>

<header>
    <div class="logo">ALZENO</div>
    <a href="logout.php">Logout</a>
</header>

<main class="container">

    <h1>Manage Products</h1>

    <p class="subtitle">
        Add, edit and manage your ALZENO products.
    </p>

    <a href="admin_dashboard.php" class="back">
        ← Back to Dashboard
    </a>

    <?php if ($message): ?>
        <div class="message"><?= h($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>


    <!-- ADD / EDIT PRODUCT FORM -->

    <section class="panel">

        <h2>
            <?= $editProduct ? "Edit Product" : "Add New Product" ?>
        </h2>

        <form method="POST" action="admin_products.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= h($_SESSION['admin_csrf']) ?>">

            <input type="hidden"
                   name="action"
                   value="<?= $editProduct ? 'update' : 'add' ?>">

            <?php if ($editProduct): ?>
                <input type="hidden"
                       name="id"
                       value="<?= (int)$editProduct['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div class="field">
                    <label>Product Name</label>
                    <input type="text"
                           name="name"
                           required
                           value="<?= h($editProduct['name'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Category</label>
                    <input type="text"
                           name="category"
                           placeholder="Women's Fashion"
                           value="<?= h($editProduct['category'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Price (BDT)</label>
                    <input type="number"
                           name="price"
                           step="0.01"
                           min="0"
                           required
                           value="<?= h($editProduct['price'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Product Image Path</label>
                    <input type="text"
                           name="image"
                           placeholder="images/product.jpg"
                           value="<?= h($editProduct['image'] ?? '') ?>">
                </div>

                <div class="field full">
                    <label>Description</label>
                    <textarea name="description"><?= h($editProduct['description'] ?? '') ?></textarea>
                </div>

                <div class="field full">

                    <button type="submit" class="btn">
                        <?= $editProduct ? "Update Product" : "Add Product" ?>
                    </button>

                    <?php if ($editProduct): ?>
                        <a href="admin_products.php" class="btn cancel">
                            Cancel
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        </form>

    </section>


    <!-- PRODUCT LIST -->

    <h2 style="margin-bottom:18px;">All Products</h2>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($products): ?>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td>#<?= (int)$product['id'] ?></td>

                        <td>
                            <?php if (!empty($product['image'])): ?>
                                <img
                                    class="product-img"
                                    src="<?= h($product['image']) ?>"
                                    alt="<?= h($product['name']) ?>"
                                >
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </td>

                        <td><?= h($product['name']) ?></td>

                        <td><?= h($product['category']) ?></td>

                        <td>
                            ৳<?= number_format((float)$product['price'], 2) ?>
                        </td>

                        <td><?= h($product['description']) ?></td>

                        <td>

                            <a class="btn edit-btn"
                               href="admin_products.php?edit=<?= (int)$product['id'] ?>">
                                Edit
                            </a>

                            <form method="POST"
                                  action="admin_products.php"
                                  class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this product?');">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= h($_SESSION['admin_csrf']) ?>">

                                <input type="hidden"
                                       name="action"
                                       value="delete">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int)$product['id'] ?>">

                                <button type="submit" class="btn delete-btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="empty">
                        No products found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>
