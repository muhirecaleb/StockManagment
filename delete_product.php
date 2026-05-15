<?php
include 'config.php';

if (!isset($_SESSION['shopkeeper_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['code'])) {
    $product_code = mysqli_real_escape_string($conn, $_GET['code']);

    mysqli_query($conn, "DELETE FROM ProductIn WHERE ProductCode='$product_code'");
    mysqli_query($conn, "DELETE FROM ProductOut WHERE ProductCode='$product_code'");
    mysqli_query($conn, "DELETE FROM Product WHERE ProductCode='$product_code'");

    header("Location: view_products.php?deleted=1");
    exit();
} else {
    header("Location: view_products.php");
    exit();
}
?>