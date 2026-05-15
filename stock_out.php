<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM Product ORDER BY ProductName");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $quantity = (int)$_POST['quantity'];
    $unit_price = (float)$_POST['unit_price'];
    $total_price = $quantity * $unit_price;

    $stock_in_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(Quantity), 0) as total FROM ProductIn WHERE ProductCode='$product_code'"))['total'];
    $stock_out_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(Quantity), 0) as total FROM ProductOut WHERE ProductCode='$product_code'"))['total'];
    $available = $stock_in_qty - $stock_out_qty;

    $check = mysqli_query($conn, "SELECT * FROM Product WHERE ProductCode='$product_code'");
    if (mysqli_num_rows($check) == 0) {
        $error = "Invalid product code!";
    } elseif ($quantity <= 0) {
        $error = "Quantity must be greater than zero!";
    } elseif ($unit_price <= 0) {
        $error = "Unit price must be greater than zero!";
    } elseif ($quantity > $available) {
        $error = "Insufficient stock! Available: $available";
    } else {
        $query = "INSERT INTO ProductOut (ProductCode, DateTime, Quantity, UnitPrice, TotalPrice) 
                  VALUES ('$product_code', NOW(), $quantity, $unit_price, $total_price)";
        if (mysqli_query($conn, $query)) {
            $success = "Stock-out recorded successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

$stock_out_records = mysqli_query($conn, "SELECT po.*, p.ProductName 
                                           FROM ProductOut po 
                                           JOIN Product p ON po.ProductCode = p.ProductCode 
                                           ORDER BY po.DateTime DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Out - XY Shop</title>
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
                <li><a href="add_product.php">Add Product</a></li>
                <li><a href="view_products.php">View Products</a></li>
                <li><a href="stock_in.php">Stock In</a></li>
                <li><a href="stock_out.php" class="active">Stock Out</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <header class="page-header">
                <h1>Record Stock Out</h1>
            </header>
            <section class="form-container">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" action="" onsubmit="return validateStockForm()">
                    <div class="form-group">
                        <label for="product_code">Product</label>
                        <select id="product_code" name="product_code" required>
                            <option value="">-- Select Product --</option>
                            <?php while ($p = mysqli_fetch_assoc($products)): ?>
                                <option value="<?php echo htmlspecialchars($p['ProductCode']); ?>"><?php echo htmlspecialchars($p['ProductCode'] . ' - ' . $p['ProductName']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="unit_price">Unit Price (RWF)</label>
                        <input type="number" id="unit_price" name="unit_price" step="0.01" min="0.01" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Record Stock Out</button>
                </form>
            </section>

            <section class="table-container" style="margin-top: 30px;">
                <h2>Recent Stock-Out Records</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date/Time</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($stock_out_records) > 0): ?>
                            <?php while ($r = mysqli_fetch_assoc($stock_out_records)): ?>
                                <tr>
                                    <td><?php echo $r['DateTime']; ?></td>
                                    <td><?php echo $r['ProductName']; ?></td>
                                    <td><?php echo $r['Quantity']; ?></td>
                                    <td>RWF <?php echo number_format($r['UnitPrice'], 2); ?></td>
                                    <td>RWF <?php echo number_format($r['TotalPrice'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No stock-out records yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>
</html>