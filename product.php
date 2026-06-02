<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">
    <h1><?php echo $row['name']; ?></h1>
    <p><?php echo $row['description']; ?></p>
    <h4>€<?php echo $row['price']; ?></h4>
    <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn">Add to Cart</a>
</div>

<?php include 'includes/footer.php'; ?>