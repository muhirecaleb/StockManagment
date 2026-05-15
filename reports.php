<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$date_condition = "";

if ($filter == 'daily') {
    $date_condition = "WHERE DATE(DateTime) = CURDATE()";
} elseif ($filter == 'weekly') {
    $date_condition = "WHERE YEARWEEK(DateTime) = YEARWEEK(CURDATE())";
} elseif ($filter == 'monthly') {
    $date_condition = "WHERE MONTH(DateTime) = MONTH(CURDATE()) AND YEAR(DateTime) = YEAR(CURDATE())";
}

$stock_in_report = mysqli_query($conn, "SELECT pi.*, p.ProductName 
                                         FROM ProductIn pi 
                                         JOIN Product p ON pi.ProductCode = p.ProductCode 
                                         $date_condition 
                                         ORDER BY pi.DateTime DESC");

$stock_out_report = mysqli_query($conn, "SELECT po.*, p.ProductName 
                                          FROM ProductOut po 
                                          JOIN Product p ON po.ProductCode = p.ProductCode 
                                          $date_condition 
                                          ORDER BY po.DateTime DESC");

$stock_in_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(TotalPrice), 0) as total, COALESCE(SUM(Quantity), 0) as qty FROM ProductIn $date_condition"));
$stock_out_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(TotalPrice), 0) as total, COALESCE(SUM(Quantity), 0) as qty FROM ProductOut $date_condition"));

$stock_status = mysqli_query($conn, "SELECT p.*, 
                                      COALESCE(pi.total_in, 0) as total_in_qty,
                                      COALESCE(po.total_out, 0) as total_out_qty,
                                      COALESCE(pi.total_in, 0) - COALESCE(po.total_out, 0) as available
                                      FROM Product p
                                      LEFT JOIN (SELECT ProductCode, SUM(Quantity) as total_in FROM ProductIn GROUP BY ProductCode) pi ON p.ProductCode = pi.ProductCode
                                      LEFT JOIN (SELECT ProductCode, SUM(Quantity) as total_out FROM ProductOut GROUP BY ProductCode) po ON p.ProductCode = po.ProductCode
                                      ORDER BY p.ProductName");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - XY Shop</title>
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
                <li><a href="stock_out.php">Stock Out</a></li>
                <li><a href="reports.php" class="active">Reports</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <header class="page-header">
                <h1>Stock Reports</h1>
                <div class="filter-buttons">
                    <a href="reports.php?filter=all" class="btn <?php echo $filter == 'all' ? 'btn-primary' : 'btn-secondary'; ?>">All Time</a>
                    <a href="reports.php?filter=daily" class="btn <?php echo $filter == 'daily' ? 'btn-primary' : 'btn-secondary'; ?>">Daily</a>
                    <a href="reports.php?filter=weekly" class="btn <?php echo $filter == 'weekly' ? 'btn-primary' : 'btn-secondary'; ?>">Weekly</a>
                    <a href="reports.php?filter=monthly" class="btn <?php echo $filter == 'monthly' ? 'btn-primary' : 'btn-secondary'; ?>">Monthly</a>
                </div>
            </header>

            <section class="cards" aria-label="Report statistics">
                <article class="card">
                    <div class="card-icon">📥</div>
                    <div class="card-info">
                        <h3>RWF <?php echo number_format($stock_in_total['total'], 2); ?></h3>
                        <p>Total Stock In Value (<?php echo $stock_in_total['qty']; ?> units)</p>
                    </div>
                </article>
                <article class="card">
                    <div class="card-icon">📤</div>
                    <div class="card-info">
                        <h3>RWF <?php echo number_format($stock_out_total['total'], 2); ?></h3>
                        <p>Total Stock Out Value (<?php echo $stock_out_total['qty']; ?> units)</p>
                    </div>
                </article>
                <article class="card">
                    <div class="card-icon">📊</div>
                    <div class="card-info">
                        <h3>RWF <?php echo number_format($stock_in_total['total'] - $stock_out_total['total'], 2); ?></h3>
                        <p>Net Stock Value</p>
                    </div>
                </article>
            </section>

            <section class="report-section">
                <h2>Stock Status</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Total Stock In</th>
                                <th>Total Stock Out</th>
                                <th>Available Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($stock_status) > 0): ?>
                                <?php while ($s = mysqli_fetch_assoc($stock_status)): ?>
                                    <tr>
                                        <td><?php echo $s['ProductCode']; ?></td>
                                        <td><?php echo $s['ProductName']; ?></td>
                                        <td><?php echo $s['total_in_qty']; ?></td>
                                        <td><?php echo $s['total_out_qty']; ?></td>
                                        <td><?php echo $s['available']; ?></td>
                                        <td>
                                            <?php if ($s['available'] <= 0): ?>
                                                <span class="badge badge-danger">Out of Stock</span>
                                            <?php elseif ($s['available'] <= 10): ?>
                                                <span class="badge badge-warning">Low Stock</span>
                                            <?php else: ?>
                                                <span class="badge badge-success">In Stock</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No products found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="report-section">
                <h2>Stock In Records</h2>
                <div class="table-container">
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
                            <?php if (mysqli_num_rows($stock_in_report) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($stock_in_report)): ?>
                                    <tr>
                                        <td><?php echo $r['DateTime']; ?></td>
                                        <td><?php echo htmlspecialchars($r['ProductName']); ?></td>
                                        <td><?php echo $r['Quantity']; ?></td>
                                        <td>RWF <?php echo number_format($r['UnitPrice'], 2); ?></td>
                                        <td>RWF <?php echo number_format($r['TotalPrice'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No stock-in records for selected period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="report-section">
                <h2>Stock Out Records</h2>
                <div class="table-container">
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
                            <?php if (mysqli_num_rows($stock_out_report) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($stock_out_report)): ?>
                                    <tr>
                                        <td><?php echo $r['DateTime']; ?></td>
                                        <td><?php echo htmlspecialchars($r['ProductName']); ?></td>
                                        <td><?php echo $r['Quantity']; ?></td>
                                        <td>RWF <?php echo number_format($r['UnitPrice'], 2); ?></td>
                                        <td>RWF <?php echo number_format($r['TotalPrice'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No stock-out records for selected period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>