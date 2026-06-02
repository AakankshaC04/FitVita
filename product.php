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
    <img src="/FitVita/assets/images/products/<?php echo $row['image']; ?>" class="img-fluid mb-4" style="max-height:300px; object-fit:cover;">
<h1><?php echo $row['name']; ?></h1>
<p><?php echo $row['description']; ?></p>
<h4>€<?php echo $row['price']; ?></h4>
<p>Stock: <?php echo $row['stock']; ?></p>
<form action="cart.php" method="GET">

    <input type="hidden"
           name="action"
           value="add">

    <input type="hidden"
           name="id"
           value="<?php echo $row['id']; ?>">

    <label>Quantity:</label>

    <input type="number"
           name="qty"
           value="1"
           min="1"
           class="form-control mb-3"
           style="width:120px;">

    <button class="btn">
        Add To Cart
    </button>

</form></div>

<?php include 'includes/footer.php'; ?>