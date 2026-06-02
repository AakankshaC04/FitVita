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
        <div class="col-md-3">
            <div class="card p-3 text-center">🥬<h4>Organic Foods</h4></div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">🍎<h4>Fresh Produce</h4></div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">💪<h4>Fitness Gear</h4></div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">🧘<h4>Wellness</h4></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>