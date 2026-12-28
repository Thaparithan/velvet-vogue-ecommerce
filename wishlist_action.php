<?php
session_start();

// Initialize wishlist if it doesn't exist
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($action == 'add' && $product_id > 0) {
    // Only add if it's not already in the wishlist
    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
    }
    header("Location: user/wishlist.php");
    exit();

} elseif ($action == 'remove' && $product_id > 0) {
    // Find and remove the item
    if (($key = array_search($product_id, $_SESSION['wishlist'])) !== false) {
        unset($_SESSION['wishlist'][$key]);
    }
    // Re-index the array to keep things clean
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); 
    header("Location: user/wishlist.php");
    exit();

} else {
    header("Location: index.php");
    exit();
}
?>