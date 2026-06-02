<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2E7D32;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/FitVita/index.php">FitVita 🌿</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
            <span class="navbar-toggler-icon"></span>
        </button>
    
        <div class="collapse navbar-collapse" id="navbar">

    <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link text-white" href="/FitVita/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/FitVita/shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/FitVita/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/FitVita/cart.php">Cart</a></li>

        <?php if(isset($_SESSION["user_name"])) { ?>

            <li class="nav-item"><a class="nav-link text-white" href="/FitVita/orders.php">
                    Orders</a></li>

            <?php if($_SESSION["role"] === "admin") { ?>
                <li class="nav-item"><a class="nav-link text-white" href="/FitVita/admin/dashboard.php">
                        Admin</a></li>
            <?php } ?>

            <li class="nav-item">
                <span class="nav-link text-warning">
                    Hi👋 <?php echo $_SESSION["user_name"]; ?></span></li>

            <li class="nav-item"><a class="nav-link text-white" href="/FitVita/logout.php">Logout</a></li>

        <?php } else { ?>

            <li class="nav-item"><a class="nav-link text-white" href="/FitVita/login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="/FitVita/register.php">Register</a></li>

        <?php } ?></ul>
        </div>
    </div>
</nav>