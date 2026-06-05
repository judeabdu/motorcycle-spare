<?php

require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $product = mysqli_real_escape_string($conn, $_POST['product']);
    $quantity = intval($_POST['quantity']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Save to database
    $query = mysqli_query($conn,
        "INSERT INTO orders
        (customer_name, customer_phone, product_name, quantity, notes)
        VALUES
        ('$name', '$phone', '$product', '$quantity', '$notes')"
    );

    if ($query) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }

}