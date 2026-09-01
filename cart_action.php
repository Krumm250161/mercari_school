<?php
session_start();

// Initialize the cart session array if it doesn't exist yet
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$action = $_GET['action'] ?? '';
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id > 0) {
    if ($action === 'add') {
        // Add item ID to the cart array if it isn't already there
        if (!in_array($product_id, $_SESSION['cart'])) {
            $_SESSION['cart'][] = $product_id;
        }
        header("Location: cart.php"); // Take them directly to see their cart
        exit;
    } 
    
    if ($action === 'remove') {
        // Find the item and remove it from the array
        if (($key = array_search($product_id, $_SESSION['cart'])) !== false) {
            unset($_SESSION['cart'][$key]);
        }
        header("Location: cart.php");
        exit;
    }
}

header("Location: index.php");
exit;
?>