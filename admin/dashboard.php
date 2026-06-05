<?php

require_once 'includes/auth.php';

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>
Welcome to Masaka Bike Parts Admin
</h2>

<hr>

<a
href="add-product.php"
class="btn btn-success">

Add Product

</a>

<a
href="products.php"
class="btn btn-primary">

Manage Products

</a>

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</body>
</html>