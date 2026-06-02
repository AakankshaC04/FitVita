<?php
include '../includes/auth.php';
include '../includes/db.php';

$users = mysqli_query($conn,
"SELECT * FROM users");
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-5">

    <h1>Users</h1>

    <table class="table">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($users)){ ?>

        <tr>

            <td><?php echo $row["id"]; ?></td>

            <td><?php echo $row["name"]; ?></td>

            <td><?php echo $row["email"]; ?></td>

            <td><?php echo $row["role"]; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>