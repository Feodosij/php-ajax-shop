<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// connect db file
require_once '../db.php';

// set the response type to JSON
header('Content-Type: application/json');

// initializing the cart in the session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// get the action and product ID from the POST request
$action = $_POST['action'] ?? null;
$product_id = (int)($_POST['product_id'] ?? 0);

// default response
$response = [
    'success' => false,
    'message' => 'Unknown action'
];

switch ($action) {
    // addition product to cart
    case 'add':
        if ($product_id > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity']++;
            } else {
                $_SESSION['cart'][$product_id] = ['quantity' => 1];
            }

            $response['success'] = true;
            $response['message'] = 'The product has been added to the cart';
        } else {
            $response['message'] = 'Invalid product ID';
        }

        break;
    // remove product from cart
    case 'remove':
        if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);

            $response['success'] = true;
            $response['message'] = 'Product removed!';
        } else {
            $response['message'] = 'The product was not found in the cart';
        }
        break;
    // clear cart
    case 'clear':
        $_SESSION['cart'] = [];
        $response['success'] = true;
        $response['message'] = 'Cart clear!';
        break;
}

// cart count
$response['cart_count'] = count($_SESSION['cart']);

// send json response to client
echo json_encode($response);