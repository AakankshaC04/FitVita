<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/db.php';
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Shop</h1>

    <div class="row g-3">
        <?php
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-3">
                <div class="card p-3 h-100 text-center">
                    <h5><?php echo $row['name']; ?></h5>
                    <p>€<?php echo $row['price']; ?></p>
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="btn mb-2">View</a>
                    <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn">Add to Cart</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>