<?php
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-5">

    <h1>Admin Dashboard</h1>

    <div class="list-group mt-4">

        <a href="products.php" class="list-group-item">
            Products
        </a>

        <a href="categories.php" class="list-group-item">
            Categories
        </a>

        <a href="orders.php" class="list-group-item">
            Orders
        </a>

        <a href="users.php" class="list-group-item">
            Users
        </a>

    </div>

</div>

<?php include '../includes/footer.php'; ?>