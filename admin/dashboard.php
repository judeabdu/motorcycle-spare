<?php

require_once 'includes/auth.php';
require_once '../includes/db.php';

$totalProducts = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM products"
    )
);

$totalCategories = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM categories"
    )
);

$totalOrders = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM orders"
    )
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.stat-card{
    border:none;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.stat-icon{
    font-size:40px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">

<i class="fas fa-motorcycle"></i>
Masaka Bike Parts Admin

</span>

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</nav>

<div class="container mt-4">

<h2 class="mb-4">
Dashboard Overview
</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card stat-card">

<div class="card-body text-center">

<i class="fas fa-box stat-icon text-primary"></i>

<h3 class="mt-3">
<?= $totalProducts['total']; ?>
</h3>

<h5>Total Products</h5>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card stat-card">

<div class="card-body text-center">

<i class="fas fa-list stat-icon text-success"></i>

<h3 class="mt-3">
<?= $totalCategories['total']; ?>
</h3>

<h5>Categories</h5>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card stat-card">

<div class="card-body text-center">

<i class="fas fa-shopping-cart stat-icon text-warning"></i>

<h3 class="mt-3">
<?= $totalOrders['total']; ?>
</h3>

<h5>Orders</h5>

</div>

</div>

</div>

</div>

<hr>

<h4 class="mb-3">
Quick Actions
</h4>

<div class="row">

<div class="col-md-3 mb-3">

<a
href="add-product.php"
class="btn btn-success w-100 p-3">

<i class="fas fa-plus"></i><br>
<div class="col-md-3 mb-3">

<a href="orders.php"
class="btn btn-warning w-100 p-3">

<i class="fas fa-shopping-cart"></i><br>
View Orders

</a>

</div>
Add Product

</a>

</div>

<div class="col-md-3 mb-3">

<a
href="products.php"
class="btn btn-primary w-100 p-3">

<i class="fas fa-boxes"></i><br>
Manage Products

</a>

</div>

<div class="col-md-3 mb-3">

<a
href="../products.php"
class="btn btn-info w-100 p-3">

<i class="fas fa-store"></i><br>
View Shop

</a>

</div>

<div class="col-md-3 mb-3">

<a
href="logout.php"
class="btn btn-danger w-100 p-3">

<i class="fas fa-sign-out-alt"></i><br>
Logout

</a>

</div>

</div>

<?php

$latestProducts = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     ORDER BY id DESC
     LIMIT 5"
);

?>

<div class="card mt-4">

<div class="card-header">

Latest Products

</div>

<div class="card-body">

<table class="table table-striped">

<tr>

<th>Name</th>
<th>Price</th>
<th>Stock</th>

</tr>

<?php while($row = mysqli_fetch_assoc($latestProducts)){ ?>

<tr>

<td>
<?= htmlspecialchars($row['name']); ?>
</td>

<td>
UGX <?= number_format($row['price']); ?>
</td>

<td>
<?= $row['stock']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>