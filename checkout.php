<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'] ?? array();

if (empty($cart_items)) {
    header("Location: index.php");
    exit;
}

$ids_string = implode(',', array_map('intval', $cart_items));

// Fetch product details along with seller details
$query = "SELECT products.*, users.username, users.email 
          FROM products 
          JOIN users ON products.user_id = users.id 
          WHERE products.id IN ($ids_string)";
$result = $conn->query($query);

$items_ordered = [];
while ($row = $result->fetch_assoc()) {

    $items_ordered[] = $row;
    
    // 💾 LOG THE TRANSACTION INTO THE ORDERS TABLE
  // ... inside your checkout.php while loop:
$seller_id = $row['user_id'];
$product_id = $row['id'];
$price = $row['price'];

// 1. (Your existing order insert statement here)
$log_stmt = $conn->prepare("INSERT INTO orders (buyer_id, seller_id, product_id, price) VALUES (?, ?, ?, ?)");
$log_stmt->bind_param("iiii", $buyer_id, $seller_id, $product_id, $price);
$log_stmt->execute();
$log_stmt->close();

// 2. 🌟 ADD THIS NEW COMMAND TO SET STATUS TO SOLD:
$update_stmt = $conn->prepare("UPDATE products SET status = 'sold' WHERE id = ?");
$update_stmt->bind_param("i", $product_id);
$update_stmt->execute();
$update_stmt->close();
}

// Clear the cart
$_SESSION['cart'] = array();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Placed - LockerFlip</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; text-align: center; }
        .success-container { max-width: 650px; margin: 50px auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: left; }
        h1 { color: #2ecc71; margin-top: 0; text-align: center; }
        .order-box { border: 1px solid #eee; padding: 15px; border-radius: 6px; margin-bottom: 15px; background: #fafafa; }
        .item-title { font-weight: bold; font-size: 16px; margin: 0; }
        .owner-contact { margin-top: 8px; font-size: 14px; color: #555; background: #eef7f2; padding: 10px; border-radius: 4px; border-left: 4px solid #2ecc71; }
        .btn { display: block; text-align: center; background: #333; color: white; text-decoration: none; padding: 12px; border-radius: 4px; font-weight: bold; margin-top: 25px; }
        .btn:hover { background: #ff3366; }
    </style>
</head>
<body>

    <div class="success-container">
        <h1>🎉 Order Placed Successfully!</h1>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">Your layout simulation goes through. Please contact the item owners below to arrange pick-up/hand-off on campus!</p>
        
        <h3>Items to Coordinate:</h3>
        
        <?php foreach ($items_ordered as $item): ?>
            <div class="order-box">
                <p class="item-title">📦 <?php echo htmlspecialchars($item['title']); ?> — <span style="color: #ff3366;">¥<?php echo number_format($item['price'], 0); ?></span></p>
                <div class="owner-contact">
                    <strong>Owner Username:</strong> <?php echo htmlspecialchars($item['username']); ?><br>
                    <strong>📧 Owner Email Address:</strong> <a href="mailto:<?php echo htmlspecialchars($item['email']); ?>"><?php echo htmlspecialchars($item['email']); ?></a>
                </div>
            </div>
        <?php endforeach; ?>

        <a href="index.php" class="btn">Return to Marketplace</a>
    </div>

</body>
</html>