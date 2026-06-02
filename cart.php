<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_GET['action'] == 'add') {

    $qty = isset($_GET['qty'])
           ? intval($_GET['qty'])
           : 1;

    if (isset($_SESSION['cart'][$id])) {

        $_SESSION['cart'][$id] += $qty;

    } else {

        $_SESSION['cart'][$id] = $qty;
    }
}

    if ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$id]);
    }
}
?>

<div class="container mt-5">
    <h1 class="mb-4">Cart</h1>

    <?php if (empty($_SESSION['cart'])) { ?>
        <p>Your cart is empty.</p>
    <?php } else { ?>
        <table class="table">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th></th>
            </tr>

            <?php
            $grandTotal = 0;

            foreach ($_SESSION['cart'] as $id => $qty) {
                $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
                $product = mysqli_fetch_assoc($result);
                $total = $product['price'] * $qty;
                $grandTotal += $total;
            ?>
                <tr>
                    <td><?php echo $product['name']; ?></td>
                    <td>€<?php echo $product['price']; ?></td>
                    <td><?php echo $qty; ?></td>
                    <td>€<?php echo $total; ?></td>
                    <td><a href="cart.php?action=remove&id=<?php echo $id; ?>">Remove</a></td>
                </tr>
            <?php } ?>
        </table>

        <h4>Grand Total: €<?php echo $grandTotal; ?></h4>
<a href="checkout.php" class="btn">Checkout</a>        
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>