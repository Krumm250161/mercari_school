<?php
session_start();
include 'config.php';

// (Optional) If you want to lock this page down to only an 'admin' user profile:
// if ($_SESSION['username'] !== 'admin') { die("Access Denied."); }

// Fetch every transaction with usernames and product titles mapped
$query = "SELECT 
            orders.id AS order_id,
            orders.price AS sale_price,
            orders.order_date,
            products.title AS product_title,
            buyer_user.username AS buyer_name,
            seller_user.username AS seller_name
          FROM orders
          JOIN products ON orders.product_id = products.id
          JOIN users AS buyer_user ON orders.buyer_id = buyer_user.id
          JOIN users AS seller_user ON orders.seller_id = seller_user.id
          ORDER BY orders.id DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - LockerFlip</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 20px; }
        .admin-box { max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        h1 { color: #333; margin-top: 0; border-bottom: 2px solid #333; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #333; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .price-tag { color: #ff3366; font-weight: bold; }
        .back-btn { text-decoration: none; color: #666; font-weight: bold; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="admin-box">
        <a href="index.php" class="back-btn">← Back to Marketplace</a>
        <h1>📊 LockerFlip Administration Dashboard</h1>
        <h3>Live Transaction Tracking</h3>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date/Time</th>
                    <th>Product Item</th>
                    <th>🛒 Buyer</th>
                    <th>🏷️ Seller</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "  <td>#" . $row['order_id'] . "</td>";
                        echo "  <td>" . $row['order_date'] . "</td>";
                        echo "  <td><strong>" . htmlspecialchars($row['product_title']) . "</strong></td>";
                        echo "  <td>" . htmlspecialchars($row['buyer_name']) . "</td>";
                        echo "  <td>" . htmlspecialchars($row['seller_name']) . "</td>";
                        echo "  <td class='price-tag'>¥" . number_format($row['sale_price'], 0) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; color:#999; font-style:italic;'>No transactions recorded yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>