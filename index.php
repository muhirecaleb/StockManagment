<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Product"))['count'];

$stock_in_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(TotalPrice), 0) as total FROM ProductIn"))['total'];

$stock_out_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(TotalPrice), 0) as total FROM ProductOut"))['total'];

$stock_in_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(Quantity), 0) as total FROM ProductIn"))['total'];
$stock_out_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(Quantity), 0) as total FROM ProductOut"))['total'];
$current_stock = $stock_in_qty - $stock_out_qty;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - XY Shop</title>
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
                <li><a href="index.php" class="active">Dashboard</a></li>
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
                <div class="page-title">
                    <span class="eyebrow">Dashboard overview</span>
                    <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                </div>
                <div class="page-actions">
                    <a href="add_product.php" class="btn btn-primary">Add Product</a>
                    <a href="view_products.php" class="btn btn-secondary">View Products</a>
                </div>
            </header>

            <div class="hero-grid">
                <section class="hero-card">
                    <h2>Stock control, simplified</h2>
                    <p>Quickly track inventory, register incoming stock, and keep your product list organized with a clean dashboard designed for fast daily use.</p>
                </section>
                <section class="summary-card">
                    <h2>Today’s snapshot</h2>
                    <div class="summary-list">
                        <div class="summary-item">
                            <strong>Products</strong>
                            <span><?php echo $product_count; ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Available stock</strong>
                            <span><?php echo number_format($current_stock); ?> units</span>
                        </div>
                        <div class="summary-item">
                            <strong>Stock in</strong>
                            <span>RWF <?php echo number_format($stock_in_total, 2); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Stock out</strong>
                            <span>RWF <?php echo number_format($stock_out_total, 2); ?></span>
                        </div>
                    </div>
                </section>
            </div>

            <section class="cards" aria-label="Dashboard statistics">
                <article class="card">
                    <div class="card-icon">📦</div>
                    <div class="card-info">
                        <h3><?php echo $product_count; ?></h3>
                        <p>Total Products</p>
                    </div>
                </article>
                <article class="card">
                    <div class="card-icon">📥</div>
                    <div class="card-info">
                        <h3><?php echo number_format($current_stock); ?></h3>
                        <p>Current Stock (Qty)</p>
                    </div>
                </article>
                <article class="card">
                    <div class="card-icon">💰</div>
                    <div class="card-info">
                        <h3>RWF <?php echo number_format($stock_in_total, 2); ?></h3>
                        <p>Total Stock In Value</p>
                    </div>
                </article>
                <article class="card">
                    <div class="card-icon">💸</div>
                    <div class="card-info">
                        <h3>RWF <?php echo number_format($stock_out_total, 2); ?></h3>
                        <p>Total Stock Out Value</p>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>