<?php
include 'includes/auth.php';
include 'includes/db.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty) {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);
    $total += $product['price'] * $qty;
}

mysqli_query($conn, "INSERT INTO orders(user_id,total_amount,status) VALUES($user_id,$total,'pending')");
$order_id = mysqli_insert_id($conn);

foreach ($_SESSION['cart'] as $id => $qty) {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);
    $price = $product['price'];

    mysqli_query($conn, "INSERT INTO order_items(order_id,product_id,quantity,price) VALUES($order_id,$id,$qty,$price)");
}

$_SESSION['cart'] = [];
header("Location: orders.php");
exit;
?>