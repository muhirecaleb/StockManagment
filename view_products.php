<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT p.*, 
          COALESCE(pi.total_in, 0) as total_in_qty,
          COALESCE(po.total_out, 0) as total_out_qty,
          COALESCE(pi.total_in, 0) - COALESCE(po.total_out, 0) as available_stock
          FROM Product p
          LEFT JOIN (SELECT ProductCode, SUM(Quantity) as total_in FROM ProductIn GROUP BY ProductCode) pi ON p.ProductCode = pi.ProductCode
          LEFT JOIN (SELECT ProductCode, SUM(Quantity) as total_out FROM ProductOut GROUP BY ProductCode) po ON p.ProductCode = po.ProductCode
          ORDER BY p.ProductName";

$products = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products - XY Shop</title>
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
                <li><a href="view_products.php" class="active">View Products</a></li>
                <li><a href="stock_in.php">Stock In</a></li>
                <li><a href="stock_out.php">Stock Out</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <header class="page-header">
                <h1>Available Products</h1>
                <a href="add_product.php" class="btn btn-primary">Add New Product</a>
            </header>
            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">Product deleted successfully!</div>
            <?php endif; ?>
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success">Product updated successfully!</div>
            <?php endif; ?>
            <section class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Stock In (Qty)</th>
                            <th>Stock Out (Qty)</th>
                            <th>Available Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($products) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($products)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['ProductCode']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ProductName']); ?></td>
                                    <td><?php echo $row['total_in_qty']; ?></td>
                                    <td><?php echo $row['total_out_qty']; ?></td>
                                    <td><?php echo $row['available_stock']; ?></td>
                                    <td class="actions">
                                        <a href="update_product.php?code=<?php echo urlencode($row['ProductCode']); ?>" class="btn btn-sm btn-edit">Update</a>
                                        <a href="delete_product.php?code=<?php echo urlencode($row['ProductCode']); ?>" class="btn btn-sm btn-delete" onclick="return confirmDelete()">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No products found. <a href="add_product.php">Add your first product</a></td>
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