<?php

require_once 'includes/db.php';
include 'includes/header.php';

$products = mysqli_query(
    $conn,
    "SELECT p.*, c.category_name
     FROM products p
     LEFT JOIN categories c
     ON p.category_id = c.id
     ORDER BY p.id DESC"
);

?>

<div class="container my-5">

    <h1 class="text-center mb-5">
        Our Products
    </h1>

    <div class="row">

        <?php if(mysqli_num_rows($products) > 0){ ?>

            <?php while($row = mysqli_fetch_assoc($products)){ ?>

                <?php

                $image = !empty($row['image'])
                    ? "uploads/products/".$row['image']
                    : "assets/images/no-image.jpg";

                ?>

                <div class="col-md-4 mb-4">

                    <div class="card h-100 shadow-sm">

                        <img
                        src="<?= $image; ?>"
                        class="card-img-top"
                        style="height:250px;object-fit:cover;"
                        alt="<?= htmlspecialchars($row['name']); ?>">

                        <div class="card-body">

                            <?php if(!empty($row['category_name'])){ ?>

                                <span class="badge bg-primary mb-2">
                                    <?= htmlspecialchars($row['category_name']); ?>
                                </span>

                            <?php } ?>

                            <h5>
                                <?= htmlspecialchars($row['name']); ?>
                            </h5>

                            <p>
                                <?= htmlspecialchars($row['description']); ?>
                            </p>

                            <h4 class="text-success">

                                UGX <?= number_format($row['price']); ?>

                            </h4>

                            <p>

                                Stock:
                                <strong>
                                    <?= $row['stock']; ?>
                                </strong>

                            </p>

                            <?php if($row['stock'] > 0){ ?>

                                <button
                                class="btn btn-success w-100 orderBtn"
                                data-product="<?= htmlspecialchars($row['name']); ?>">

                                    Order Now

                                </button>

                            <?php } else { ?>

                                <button
                                class="btn btn-secondary w-100"
                                disabled>

                                    Out of Stock

                                </button>

                            <?php } ?>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info text-center">

                    No products available yet.

                </div>

            </div>

        <?php } ?>

    </div>

</div>

<?php include 'order.php'; ?>
<?php include 'includes/footer.php'; ?>