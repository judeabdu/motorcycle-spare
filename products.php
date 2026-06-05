<?php
include('includes/db.php');
include('includes/header.php');

$result = mysqli_query(
$conn,
"SELECT * FROM products ORDER BY id DESC"
);
?>

<div class="container mt-5">

<div class="row">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4 mb-4">

<div class="card h-100">

<img
src="uploads/products/<?php echo $row['image']; ?>"
class="card-img-top"
height="250"
style="object-fit:cover;"
>

<div class="card-body">

<h5>
<?php echo $row['name']; ?>
</h5>

<p>
UGX <?php echo number_format($row['price']); ?>
</p>

<button
class="btn btn-success orderBtn"
data-name="<?php echo $row['name']; ?>"
>
Order Now
</button>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include('order.php'); ?>

<?php include('includes/footer.php'); ?>