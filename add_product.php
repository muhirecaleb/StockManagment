<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);

    $check = mysqli_query($conn, "SELECT * FROM Product WHERE ProductCode='$product_code'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Product code already exists!";
    } else {
        $query = "INSERT INTO Product (ProductCode, ProductName) VALUES ('$product_code', '$product_name')";
        if (mysqli_query($conn, $query)) {
            $success = "Product added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - XY Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar" role="navigation" aria-label="Main navigation">
            <div class="sidebar-header">
                <h2>XY Shop</h2>
                <p>Welcome, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="add_product.php" class="active">Add Product</a></li>
                <li><a href="view_products.php">View Products</a></li>
                <li><a href="stock_in.php">Stock In</a></li>
                <li><a href="stock_out.php">Stock Out</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <header class="page-header">
                <h1>Add New Product</h1>
            </header>
            <section class="form-container">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" action="" onsubmit="return validateProductForm()">
                    <div class="form-group">
                        <label for="product_code">Product Code</label>
                        <input type="text" id="product_code" name="product_code" required>
                    </div>
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" id="product_name" name="product_name" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <a href="view_products.php" class="btn btn-secondary">View Products</a>
                </form>
            </section>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>