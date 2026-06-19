<?php
require_once 'config.php';

$summary = $conn->query("
SELECT
COUNT(*) AS total_products,
SUM(stock) AS total_stock,
SUM(price * stock) AS total_value
FROM products
")->fetch_assoc();

$categoryReport = $conn->query("
SELECT
    c.name,
    COUNT(p.id) AS products,
    SUM(p.stock) AS total_stock,
    SUM(p.price * p.stock) AS total_value,
    AVG(p.price) AS avg_price
FROM categories c
LEFT JOIN products p
    ON c.id = p.categories_id
GROUP BY c.id, c.name
ORDER BY total_value DESC
");

$supplierReport = $conn->query("
SELECT
    s.name,
    COUNT(p.id) AS products,
    SUM(p.stock) AS total_stock
FROM suppliers s
LEFT JOIN products p
    ON s.id = p.suppliers_id
GROUP BY s.id, s.name
ORDER BY products DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

<?php include 'navbar.php'; ?>

<div class="container">

<h1>Inventory Reports</h1>

<p>
    <a href="index.php">← Back to Product List</a>
</p>

<h2>Overall Summary</h2>

<div>
    <p><strong>Total Products:</strong>
        <?= $summary['total_products'] ?>
    </p>

    <p><strong>Total Stock:</strong>
        <?= $summary['total_stock'] ?>
    </p>

    <p><strong>Total Inventory Value:</strong>
        ₱<?= number_format($summary['total_value'], 2) ?>
    </p>
</div>

<hr>

<h2>Per Category Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Category</th>
    <th>Products</th>
    <th>Total Stock</th>
    <th>Total Value</th>
    <th>Average Price</th>
</tr>

<?php while($row = $categoryReport->fetch_assoc()): ?>
<tr>

    <td><?= htmlspecialchars($row['name']) ?></td>

    <td><?= $row['products'] ?? 0 ?></td>

    <td><?= $row['total_stock'] ?? 0 ?></td>

    <td>
        ₱<?= number_format($row['total_value'] ?? 0, 2) ?>
    </td>

    <td>
        ₱<?= number_format($row['avg_price'] ?? 0, 2) ?>
    </td>

</tr>
<?php endwhile; ?>

</table>

<br><br>

<h2>Per Supplier Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Supplier</th>
    <th>Products</th>
    <th>Total Stock</th>
</tr>

<?php while($row = $supplierReport->fetch_assoc()): ?>
<tr>

    <td><?= htmlspecialchars($row['name']) ?></td>

    <td><?= $row['products'] ?? 0 ?></td>

    <td><?= $row['total_stock'] ?? 0 ?></td>

</tr>
<?php endwhile; ?>

</table>

</div>
</div>
</body>
</html>
```
