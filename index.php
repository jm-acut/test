<?php
require_once 'config.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT
            p.id,
            p.name AS product,
            p.price,
            p.stock,
            c.name AS category,
            s.name AS supplier,
            s.phone
        FROM products p
        JOIN categories c ON p.categories_id = c.id
        JOIN suppliers s ON p.suppliers_id = s.id
        WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}

if (!empty($category)) {
    $sql .= " AND c.id = " . (int)$category;
}

$sql .= " ORDER BY c.name ASC, p.name ASC";

$result = $conn->query($sql);

$categories = $conn->query("
SELECT id, name
FROM categories
ORDER BY name
");

$stats = $conn->query("
SELECT
COUNT(*) AS total_products,
SUM(stock) AS total_stock,
SUM(price * stock) AS total_value,
SUM(stock < 20) AS low_stock
FROM products
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="container">

<?php include 'navbar.php'; ?>

<div class="container">

    <h1>Product Inventory</h1>

    <div style="margin-bottom:15px;">
        <strong>Total Products:</strong> <?= $stats['total_products'] ?> |
        <strong>Total Stock:</strong> <?= $stats['total_stock'] ?> |
        <strong>Total Value:</strong> ₱<?= number_format($stats['total_value'], 2) ?> |
        <strong>Low Stock:</strong> <?= $stats['low_stock'] ?>
    </div>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search Product"
            value="<?= htmlspecialchars($search) ?>">

        <select name="category">

            <option value="">All Categories</option>

            <?php while($cat = $categories->fetch_assoc()): ?>

                <option
                    value="<?= $cat['id'] ?>"
                    <?= $category == $cat['id'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($cat['name']) ?>

                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">
            Filter
        </button>

    </form>

    <br>

    <p>
        <a href="add.php">+ Add Product</a>
    </p>
<p>
    <a href="report.php">View Reports</a>
</p>
    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Phone</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>

        <tr>

            <td><?= $row['id'] ?></td>

            <td><?= htmlspecialchars($row['product']) ?></td>

            <td><?= htmlspecialchars($row['category']) ?></td>

            <td><?= htmlspecialchars($row['supplier']) ?></td>

            <td><?= htmlspecialchars($row['phone']) ?></td>

            <td>₱<?= number_format($row['price'], 2) ?></td>

            <td
                style="<?= $row['stock'] < 20 ? 'color:red;font-weight:bold;' : '' ?>">
                <?= $row['stock'] ?>
            </td>

            <td>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
    
    <a href="delete.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Are you sure you want to delete this product?')">
       Delete
    </a>
</td>

        </tr>

        <?php endwhile; ?>

    </table>

</div>
</div>
</body>
</html>