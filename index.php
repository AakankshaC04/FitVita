<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="hero">
    <div class="container">
        <h1>FitVita</h1>
        <h2>Health, Made Convenient.</h2>
        <p>
            Discover organic groceries, healthy foods, fitness gear and wellness products all in one place.
        </p>
        <a href="shop.php" class="btn">Shop Now</a>
    </div>
</section>

<section class="container mt-5 mb-5">
    <h2 class="text-center mb-4">Shop By Category</h2>

    <div class="row g-3">
        <a href="shop.php?category=1" class="text-decoration-none text-dark">
            <div class="col-md-3">
            <div class="card p-3 text-center">🥬<h4>Organic Foods</h4></div>
        </a></div>
        <div class="col-md-3">
                    <a href="shop.php?category=2" class="text-decoration-none text-dark">
            <div class="card p-3 text-center">🍎<h4>Fresh Produce</h4></div>
        </a></div>
        <div class="col-md-3">
                    <a href="shop.php?category=3" class="text-decoration-none text-dark">
            <div class="card p-3 text-center">💪<h4>Fitness Gear</h4></div>
        </a></div>
        <div class="col-md-3">
            <a href="shop.php?category=4" class="text-decoration-none text-dark">
                <div class="card p-3 text-center">🧘<h4>Wellness</h4></div>
            </a>
        </div>
    </div>
</section>

<?php
include 'includes/db.php';

$featured = mysqli_query($conn,
"SELECT * FROM products
WHERE is_featured = 1
LIMIT 4");
?>

<section class="container mt-5 mb-5">

    <h2 class="text-center mb-4">
        Featured Products
    </h2>

    <div class="row">

        <?php while($row=mysqli_fetch_assoc($featured)){ ?>

        <div class="col-md-3">

            <div class="card p-3 text-center">

                <img
                src="/FitVita/assets/images/products/<?php echo $row['image']; ?>"
                class="img-fluid mb-3"
                style="height:180px;object-fit:cover;">

                <h5>
                    <?php echo $row['name']; ?>
                </h5>

                <p>
                    €<?php echo $row['price']; ?>
                </p>

                <a
                href="product.php?id=<?php echo $row['id']; ?>"
                class="btn">
                    View
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</section>
<section class="container mt-5 mb-5">

    <div class="row text-center">

        <div class="col-md-3">
            <h2>14+</h2>
            <p>Products</p>
        </div>

        <div class="col-md-3">
            <h2>4</h2>
            <p>Categories</p>
        </div>

        <div class="col-md-3">
            <h2>100%</h2>
            <p>Organic Quality</p>
        </div>

        <div class="col-md-3">
            <h2>24/7</h2>
            <p>Shopping Access</p>
        </div>

    </div>

</section>
<?php include 'includes/footer.php'; ?>