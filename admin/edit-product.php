<?php

require_once 'includes/auth.php';
require_once '../includes/db.php';

$id = intval($_GET['id']);

$product = mysqli_query(
    $conn,
    "SELECT * FROM products
     WHERE id='$id'"
);

$row = mysqli_fetch_assoc($product);

if(!$row){
    die("Product not found");
}

if(isset($_POST['update'])){

    $name =
    $_POST['name'];

    $description =
    $_POST['description'];

    $price =
    $_POST['price'];

    $stock =
    $_POST['stock'];

    mysqli_query(
        $conn,
        "UPDATE products SET

        name='$name',
        description='$description',
        price='$price',
        stock='$stock'

        WHERE id='$id'"
    );

    header(
        "Location: products.php"
    );

    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Product</h2>

<form method="POST">

<label>Name</label>

<input
type="text"
name="name"
value="<?= htmlspecialchars($row['name']); ?>"
class="form-control mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control mb-3"><?= htmlspecialchars($row['description']); ?></textarea>

<label>Price</label>

<input
type="number"
name="price"
value="<?= $row['price']; ?>"
class="form-control mb-3">

<label>Stock</label>

<input
type="number"
name="stock"
value="<?= $row['stock']; ?>"
class="form-control mb-3">

<button
type="submit"
name="update"
class="btn btn-success">

Update Product

</button>

</form>

</div>

</body>
</html>