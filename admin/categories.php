<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);

    mysqli_query($conn,
    "INSERT INTO categories (name)
     VALUES ('$name')");

    header("Location: categories.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);

    mysqli_query($conn,
    "DELETE FROM categories
     WHERE id=$id");

    header("Location: categories.php");
    exit;
}

$categories = mysqli_query($conn,
"SELECT * FROM categories");
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-5">

    <h1>Categories</h1>

    <form method="post" class="mb-4">

        <input
            type="text"
            name="name"
            class="form-control mb-2"
            placeholder="Category Name"
            required>

        <button class="btn">
            Add Category
        </button>

    </form>

    <table class="table">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($categories)){ ?>

        <tr>
            <td><?php echo $row["id"]; ?></td>

            <td><?php echo $row["name"]; ?></td>

            <td>
                <a href="?delete=<?php echo $row["id"]; ?>">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>