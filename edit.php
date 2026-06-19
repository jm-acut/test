<?php
require_once 'config.php';

$id = (int)$_GET['id'];

$product = $conn->query("
SELECT *
FROM products
WHERE id = $id
")->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories");
$suppliers = $conn->query("SELECT * FROM suppliers");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $categories_id = (int)$_POST['categories_id'];
    $suppliers_id = (int)$_POST['suppliers_id'];

    $sql = "
    UPDATE products
    SET
        name='$name',
        price=$price,
        stock=$stock,
        categories_id=$categories_id,
        suppliers_id=$suppliers_id
    WHERE id=$id
    ";

    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

<?php include 'navbar.php'; ?>

<h2>Edit Product</h2>

<form method="POST">

    <p>
        Name:
        <input
            type="text"
            name="name"
            value="<?= $product['name'] ?>"
            required>
    </p>

    <p>
        Price:
        <input
            type="number"
            name="price"
            value="<?= $product['price'] ?>"
            required>
    </p>

    <p>
        Stock:
        <input
            type="number"
            name="stock"
            value="<?= $product['stock'] ?>"
            required>
    </p>

    <p>
        Category:
        <select name="categories_id">

            <?php while($cat = $categories->fetch_assoc()): ?>

            <option
                value="<?= $cat['id'] ?>"
                <?= $cat['id'] == $product['categories_id'] ? 'selected' : '' ?>>

                <?= $cat['name'] ?>

            </option>

            <?php endwhile; ?>

        </select>
    </p>

    <p>
        Supplier:
        <select name="suppliers_id">

            <?php while($sup = $suppliers->fetch_assoc()): ?>

            <option
                value="<?= $sup['id'] ?>"
                <?= $sup['id'] == $product['suppliers_id'] ? 'selected' : '' ?>>

                <?= $sup['name'] ?>

            </option>

            <?php endwhile; ?>

        </select>
    </p>

    <button type="submit">
        Update
    </button>

</form>

<p>
    <a href="index.php">Back</a>
</p>
</div>
</body>
</html>