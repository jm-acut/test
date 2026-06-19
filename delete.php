<?php
require_once 'config.php';

$id = (int)$_GET['id'];

$product = $conn->query("
SELECT
    p.*,
    c.name AS category
FROM products p
JOIN categories c ON p.categories_id = c.id
WHERE p.id = $id
")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $conn->query("
    DELETE FROM products
    WHERE id = $id
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<div class="container">

<?php include 'navbar.php'; ?>
<h2>Delete Product</h2>

<p><strong>Name:</strong> <?= $product['name'] ?></p>
<p><strong>Category:</strong> <?= $product['category'] ?></p>
<p><strong>Price:</strong> <?= $product['price'] ?></p>
<p><strong>Stock:</strong> <?= $product['stock'] ?></p>

<p>Are you sure you want to delete this product?</p>

<form method="POST">
    <button type="submit">
        Yes, Delete
    </button>

    <a href="index.php">
        Cancel
    </a>
</form>
</div>
</body>
</html>