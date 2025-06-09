<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $product_id = $_POST['id'];
        $product_name = $_POST['name'];
        $product_price = $_POST['price'];
        $product_image = $_POST['image'];
        $quantity = $_POST['quantity'];

        // Check if product exists in cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = array(
                'name' => $product_name,
                'price' => $product_price,
                'image' => $product_image,
                'quantity' => $quantity
            );
        }

        echo json_encode(array("status" => "success", "message" => "Product added to cart"));
        exit();
    }
    
    if ($_POST['action'] == 'remove') {
        $product_id = $_POST['id'];
        unset($_SESSION['cart'][$product_id]);
        echo json_encode(array("status" => "success", "message" => "Product removed from cart"));
        exit();
    }
}
?>
