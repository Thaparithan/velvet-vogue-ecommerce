<?php
session_start();

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Determine if we are adding or removing
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : 'add');

if ($action == 'add') {
    // Get product details from the form (product.php) or URL (shop.php)
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $color = isset($_POST['color']) ? $_POST['color'] : 'Default';
    $size = isset($_POST['size']) ? $_POST['size'] : 'M';

    if ($product_id > 0) {
        $found = false;
        // Check if this exact item (same color/size) is already in the cart
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id && $item['color'] == $color && $item['size'] == $size) {
                $item['quantity'] += $qty; // Just increase quantity
                $found = true;
                break;
            }
        }
        // If it's a new item, add it to the cart array
        if (!$found) {
            $_SESSION['cart'][] = [
                'cart_id' => uniqid(), // Give it a unique ID so we can delete it later
                'product_id' => $product_id,
                'quantity' => $qty,
                'color' => $color,
                'size' => $size
            ];
        }
    }
    // Send them to the cart page to see their item!
    header("Location: cart.php");
    exit();

} elseif ($action == 'increase') {
    $cart_id = isset($_GET['cart_id']) ? $_GET['cart_id'] : '';
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['cart_id'] == $cart_id) {
            $item['quantity'] += 1;
            break;
        }
    }
    header("Location: cart.php");
    exit();
} elseif ($action == 'decrease') {
    $cart_id = isset($_GET['cart_id']) ? $_GET['cart_id'] : '';
    foreach ($_SESSION['cart'] as $key => &$item) {
        if ($item['cart_id'] == $cart_id) {
            if ($item['quantity'] > 1) {
                $item['quantity'] -= 1;
            } else {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
            }
            break;
        }
    }
    header("Location: cart.php");
    exit();
} elseif ($action == 'remove') {
    $cart_id = isset($_GET['cart_id']) ? $_GET['cart_id'] : '';
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['cart_id'] == $cart_id) {
            unset($_SESSION['cart'][$key]); // Delete the item
            break;
        }
    }
    // Re-index the array so the cart number bubble works correctly
    $_SESSION['cart'] = array_values($_SESSION['cart']); 
    header("Location: cart.php");
    exit();
} elseif ($action == 'clear') {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}