<?php
require_once "../config/database.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare(
        "UPDATE products SET name=?, price=?, category=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['price'],
        $_POST['category'],
        $id
    ]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $product['name'] ?>" class="form-control mb-2" required>
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control mb-2" required>
    <input type="text" name="category" value="<?= $product['category'] ?>" class="form-control mb-2" required>

    <button class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
