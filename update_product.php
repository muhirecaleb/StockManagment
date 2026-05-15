<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['code'])) {
    header("Location: view_products.php");
    exit();
}

$product_code = mysqli_real_escape_string($conn, $_GET['code']);
$product = mysqli_query($conn, "SELECT * FROM Product WHERE ProductCode='$product_code'");

if (mysqli_num_rows($product) == 0) {
    header("Location: view_products.php");
    exit();
}

$row = mysqli_fetch_assoc($product);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);

    if ($new_code != $product_code) {
        $check = mysqli_query($conn, "SELECT * FROM Product WHERE ProductCode='$new_code'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Product code already exists!";
        }
    }

    if (!isset($error)) {
        $query = "UPDATE Product SET ProductCode='$new_code', ProductName='$product_name' WHERE ProductCode='$product_code'";
        if (mysqli_query($conn, $query)) {
            header("Location: view_products.php?updated=1");
            exit();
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
    <title>Update Product - XY Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>XY Shop</h2>
                <p>Welcome, <?php echo $_SESSION['username']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="add_product.php">Add Product</a></li>
                <li><a href="view_products.php">View Products</a></li>
                <li><a href="stock_in.php">Stock In</a></li>
                <li><a href="stock_out.php">Stock Out</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <header class="page-header">
                <h1>Update Product</h1>
            </header>
            <div class="form-container">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="product_code">Product Code</label>
                        <input type="text" id="product_code" name="product_code" value="<?php echo $row['ProductCode']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" id="product_name" name="product_name" value="<?php echo $row['ProductName']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="view_products.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>