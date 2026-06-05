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

if($row){

    $image =
    '../uploads/products/' .
    $row['image'];

    if(file_exists($image)){
        unlink($image);
    }

    mysqli_query(
        $conn,
        "DELETE FROM products
         WHERE id='$id'"
    );
}

header("Location: products.php");
exit();