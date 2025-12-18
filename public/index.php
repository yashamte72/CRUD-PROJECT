<?php
require_once "../config/database.php";

$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Data for chart
$chartQuery = $conn->query("
    SELECT category, COUNT(*) as total 
    FROM products 
    GROUP BY category
");
$chartData = $chartQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2 class="mb-3">Product List</h2>
<a href="add.php" class="btn btn-success mb-3">Add Product</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product['id'] ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= $product['price'] ?></td>
            <td><?= htmlspecialchars($product['category']) ?></td>
            <td>
                <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $product['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure?')">
                   Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Optional Chart -->
<h4 class="mt-5">Products by Category</h4>
<canvas id="categoryChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartData = <?= json_encode($chartData) ?>;

const labels = chartData.map(item => item.category);
const data = chartData.map(item => item.total);

new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Product Count',
            data: data
        }]
    }
});
</script>

</body>
</html>
