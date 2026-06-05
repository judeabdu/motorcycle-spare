<?php

require_once 'includes/auth.php';
require_once '../includes/db.php';

if(isset($_GET['update'])){

    $id = intval($_GET['id']);
    $status = $_GET['status'];

    mysqli_query($conn,
        "UPDATE orders
         SET status='$status'
         WHERE id='$id'"
    );

    header("Location: orders.php");
    exit();
}

$orders = mysqli_query($conn,
    "SELECT * FROM orders
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Customer Orders</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Back
</a>

<table class="table table-bordered table-striped">

<tr>
<th>Customer</th>
<th>Phone</th>
<th>Product</th>
<th>Qty</th>
<th>Notes</th>
<th>Status</th>
<th>Action</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($orders)){ ?>

<tr>

<td><?= htmlspecialchars($row['customer_name']); ?></td>

<td><?= htmlspecialchars($row['customer_phone']); ?></td>

<td><?= htmlspecialchars($row['product_name']); ?></td>

<td><?= $row['quantity']; ?></td>

<td><?= htmlspecialchars($row['notes']); ?></td>

<td>

<span class="badge bg-info">
<?= $row['status']; ?>
</span>

</td>

<td>

<a href="orders.php?id=<?= $row['id']; ?>&status=Completed&update=1"
class="btn btn-success btn-sm">

Done

</a>

<a href="orders.php?id=<?= $row['id']; ?>&status=Cancelled&update=1"
class="btn btn-danger btn-sm">

Cancel

</a>

</td>

<td>
<?= $row['created_at']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>