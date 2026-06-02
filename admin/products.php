<?php
include '../includes/admin_auth.php';
include '../includes/db.php';

if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    mysqli_query($conn,
    "DELETE FROM products WHERE id=$id");

    header("Location: products.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn,$_POST["name"]);
    $description = mysqli_real_escape_string($conn,$_POST["description"]);
    $price = floatval($_POST["price"]);
    $stock = intval($_POST["stock"]);
    $category_id = intval($_POST["category_id"]);

    mysqli_query($conn,
    "INSERT INTO products
    (name,description,price,stock,category_id)
    VALUES
    ('$name','$description',$price,$stock,$category_id)");

    header("Location: products.php");
    exit;
}

$categories = mysqli_query($conn,
"SELECT * FROM categories");

$products = mysqli_query($conn,
"SELECT p.*, c.name AS category_name
FROM products p
LEFT JOIN categories c
ON p.category_id=c.id");

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-5">

    <h1>Products</h1>

    <form method="post" class="mb-5">

        <input class="form-control mb-2"
               type="text"
               name="name"
               placeholder="Product Name"
               required>

        <textarea class="form-control mb-2"
                  name="description"
                  placeholder="Description"></textarea>

        <input class="form-control mb-2"
               type="number"
               step="0.01"
               name="price"
               placeholder="Price"
               required>

        <input class="form-control mb-2"
               type="number"
               name="stock"
               placeholder="Stock"
               required>

        <select class="form-control mb-2"
                name="category_id"
                required>

            <option value="">
                Select Category
            </option>

            <?php while($cat=mysqli_fetch_assoc($categories)){ ?>

            <option value="<?php echo $cat['id']; ?>">
                <?php echo $cat['name']; ?>
            </option>

            <?php } ?>

        </select>

        <button class="btn">
            Add Product
        </button>

    </form>

    <table class="table">

        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($products)){ ?>

        <tr>

            <td><?php echo $row['name']; ?></td>

            <td>€<?php echo $row['price']; ?></td>

            <td><?php echo $row['stock']; ?></td>

            <td><?php echo $row['category_name']; ?></td>

            <td>
                <a href="?delete=<?php echo $row['id']; ?>">
                    Delete
                </a>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>