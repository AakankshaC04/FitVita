<?php
include 'includes/db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', 'user')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Registered successfully. You can login now.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5">
    <h1>Register</h1>
    <p><?php echo $msg; ?></p>

    <form method="post">
        <input class="form-control mb-2" type="text" name="name" placeholder="Name" required>
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
        <button class="btn" type="submit">Register</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>