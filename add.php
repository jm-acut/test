<?php
require_once 'config.php';

$categories = $conn->query("SELECT * FROM categories");
$suppliers = $conn->query("SELECT * FROM suppliers");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $categories_id = (int)$_POST['categories_id'];
    $suppliers_id = (int)$_POST['suppliers_id'];
 

    $sql = "INSERT INTO products
            (name, price, stock, categories_id, suppliers_id)
            VALUES
            ('$name', $price, $stock, $categories_id, $suppliers_id)";

    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Product</h2>

<div class="container">

<?php include 'navbar.php'; ?> 

<form method="POST">

    <p>
        Name:
        <input type="text" name="name" required>
    </p>

    <p>
    Description:
    <textarea name="description" required></textarea>
</p>

    <p>
        Price:
        <input type="number" name="price" required>
    </p>

    <p>
        Stock:
        <input type="number" name="stock" required>
    </p>

    <p>
        Category:
        <select name="categories_id" required>

            <option value="">Select Category</option>

            <?php while($cat = $categories->fetch_assoc()): ?>

                <option value="<?= $cat['id'] ?>">
                    <?= $cat['name'] ?>
                </option>

            <?php endwhile; ?>

        </select>
    </p>

    <p>
        Supplier:
        <select name="suppliers_id" required>

            <option value="">Select Supplier</option>

            <?php while($sup = $suppliers->fetch_assoc()): ?>

                <option value="<?= $sup['id'] ?>">
                    <?= $sup['name'] ?>
                </option>

            <?php endwhile; ?>

        </select>
    </p>

    <button type="submit">Save</button>

</form>

<p><a href="index.php">Back</a></p>
</div>
</body>
</html>