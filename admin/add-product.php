<?php

require_once 'includes/auth.php';
require_once '../includes/db.php';

if(isset($_POST['save'])){

    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $newName = time().'_'.$image;

    move_uploaded_file(
        $tmp,
        '../uploads/products/'.$newName
    );

    mysqli_query(
        $conn,
        "INSERT INTO products(
            category_id,
            name,
            description,
            price,
            stock,
            image
        ) VALUES (
            '$category_id',
            '$name',
            '$description',
            '$price',
            '$stock',
            '$newName'
        )"
    );

    $success = "Product Added Successfully";
}

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Add Product</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Back
</a>

<?php if(isset($success)){ ?>
<div class="alert alert-success">
<?= $success ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Category</label>

<select
name="category_id"
class="form-control mb-3"
required>

<option value="">
Select Category
</option>

<?php while($cat=mysqli_fetch_assoc($categories)){ ?>

<option value="<?= $cat['id']; ?>">
<?= $cat['category_name']; ?>
</option>

<?php } ?>

</select>

<label>Product Name</label>

<input
type="text"
name="name"
class="form-control mb-3"
required>

<label>Description</label>

<textarea
name="description"
class="form-control mb-3">
</textarea>

<label>Price</label>

<input
type="number"
name="price"
class="form-control mb-3"
required>

<label>Stock</label>

<input
type="number"
name="stock"
class="form-control mb-3"
required>

<label>Image</label>

<input
type="file"
name="image"
class="form-control mb-3"
required>

<button
type="submit"
name="save"
class="btn btn-success">

Save Product

</button>

</form>

</div>

</body>
</html>