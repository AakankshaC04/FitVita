<?php
include 'includes/auth.php';
include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';


$user_id = $_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id ORDER BY id DESC");
?>

<div class="container mt-5">
    <h1>My Orders</h1>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td>€<?php echo $row['total_amount']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>