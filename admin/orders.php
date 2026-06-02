<?php
include '../includes/auth.php';
include '../includes/db.php';

$orders = mysqli_query($conn,
"SELECT orders.*, users.name
 FROM orders
 JOIN users
 ON orders.user_id = users.id");
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-5">

    <h1>Orders</h1>

    <table class="table">

        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($orders)){ ?>

        <tr>

            <td><?php echo $row["id"]; ?></td>

            <td><?php echo $row["name"]; ?></td>

            <td>
                €<?php echo $row["total_amount"]; ?>
            </td>

            <td>
                <?php echo $row["status"]; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>