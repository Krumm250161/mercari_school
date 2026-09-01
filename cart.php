<?php
session_start();
include 'config.php';

$cart_items = $_SESSION['cart'] ?? array();
$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - LockerFlip</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; }
        header { background: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        header h1 { margin: 0; color: #333; font-size: 24px; }
        header a { color: #333; text-decoration: none; font-weight: bold; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        
        .cart-item { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
        .cart-info { display: flex; align-items: center; gap: 20px; }
        .cart-info img { width: 90px; height: 90px; object-fit: cover; border-radius: 6px; }
        .cart-title { font-size: 18px; font-weight: bold; margin: 0; }
        .cart-price { color: #ff3366; font-weight: bold; margin-top: 5px; }
        
        .remove-btn { color: #999; text-decoration: none; font-size: 14px; }
        .remove-btn:hover { color: #ff3366; text-decoration: underline; }
        
        .summary-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-top: 30px; text-align: right; }
        .total-label { font-size: 18px; color: #555; }
        .total-amount { font-size: 28px; font-weight: bold; color: #333; margin-top: 5px; }
        .checkout-btn { display: inline-block; background: #333; color: white; text-decoration: none; padding: 12px 30px; border-radius: 4px; font-weight: bold; font-size: 16px; margin-top: 15px; }
        .checkout-btn:hover { background: #ff3366; }
    </style>
</head>
<body>

    <header>
        <h1>🛒 Shopping Cart</h1>
        <a href="index.php">← Continue Shopping</a>
    </header>

    <div class="container">
        <h2>Your Selected Items</h2>

        <div class="cart-list">
            <?php 
            if (!empty($cart_items)) {
                // Convert array of IDs into a comma-separated string for SQL (e.g., "1,4,7")
                $ids_string = implode(',', array_map('intval', $cart_items));
                
                $query = "SELECT * FROM products WHERE id IN ($ids_string)";
                $result = $conn->query($query);

                while ($row = $result->fetch_assoc()) {
                    $total_price += $row['price'];
                    echo "<div class='cart-item'>";
                    echo "    <div class='cart-info'>";
                    echo "        <img src='uploads/" . $row['image_name'] . "' alt='Product Image'>";
                    echo "        <div>";
                    echo "            <p class='cart-title'>" . htmlspecialchars($row['title']) . "</p>";
                    echo "            <p class='cart-price'>¥" . number_format($row['price'], 0) . "</p>";
                    echo "        </div>";
                    echo "    </div>";
                    echo "    <a href='cart_action.php?action=remove&id=" . $row['id'] . "' class='remove-btn'>Remove</a>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color:#777; font-style:italic; text-align: center; margin-top: 40px;'>Your cart is empty.</p>";
            }
            ?>
        </div>

        <?php if (!empty($cart_items)): ?>
            <div class="summary-card">
                <div class="total-label">Subtotal</div>
                <div class="total-amount">¥<?php echo number_format($total_price, 0); ?></div>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>