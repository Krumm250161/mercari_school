<?php
session_start(); // 1. CRITICAL: Add this at the absolute top to read logged-in users!
include 'config.php';

// 2. Get the ID from the URL
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // 3. Fetch the product details and join the users table to find out who the seller is
    $stmt = $conn->prepare("
        SELECT products.*, users.username 
        FROM products 
        JOIN users ON products.user_id = users.id 
        WHERE products.id = ?
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        die("Product not found!");
    }
    $stmt->close();

    // 4. THIS IS YOUR NEW WISHLIST CHECK
    $is_favorited = false;
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $fav_check = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
        $fav_check->bind_param("ii", $user_id, $product_id);
        $fav_check->execute();
        if ($fav_check->get_result()->num_rows > 0) {
            $is_favorited = true;
        }
        $fav_check->close();
    }

} else {
    die("No product specified.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['title']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; }
        header { background: white; padding: 20px; border-bottom: 1px solid #ddd; }
        header a { color: #333; text-decoration: none; font-weight: bold; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; gap: 30px; }
        .product-image { max-width: 50%; border-radius: 8px; object-fit: cover; }
        .product-details { max-width: 50%; display: flex; flex-direction: column; justify-content: space-between; }
        .price { font-size: 24px; font-weight: bold; color: #ff3366; margin: 10px 0; }
        .description { color: #555; line-height: 1.6; }
        .buy-btn { background: #333; color: white; border: none; padding: 12px; font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold; text-align: center; text-decoration: none;}
        .buy-btn:hover { background: #ff3366; }
        
        /* Wishlist element styling */
        .wishlist-link { text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: bold; font-size: 16px; margin-bottom: 15px; transition: opacity 0.2s; }
        .wishlist-link:hover { opacity: 0.8; }
    </style>
</head>
<body>

    <header>
        <div style="max-width: 800px; margin: 0 auto;">
            <a href="index.php">← Back to Marketplace</a>
        </div>
    </header>

    <div class="container">
        <img class="product-image" src="uploads/<?php echo $product['image_name']; ?>" alt="Product Image">
        
        <div class="product-details">
            <div>
                <h2><?php echo htmlspecialchars($product['title']); ?></h2>
                <p style="color: #666; font-size: 14px; margin-top: -10px;">
                    Listed by: <strong><?php echo htmlspecialchars($product['username']); ?></strong>
                </p>
                <p class="price">¥<?php echo number_format($product['price'], 0); ?></p>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
                <h3>Description</h3>
                <p class="description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <div>
                <a href="favorite_action.php?product_id=<?php echo $product['id']; ?>" class="wishlist-link" style="color: <?php echo $is_favorited ? '#ff3366' : '#666'; ?>;">
                    <span><?php echo $is_favorited ? '❤️ Favorited' : '🖤 Add to Wishlist'; ?></span>
                </a>
                
               <?php if (isset($product['status']) && $product['status'] === 'sold'): ?>
    <a href="#" class="buy-btn" style="background: #999; cursor: not-allowed;" onclick="event.preventDefault(); alert('This item has already been sold!');">Sold Out</a>
<?php else: ?>
    <a href="cart_action.php?action=add&id=<?php echo $product['id']; ?>" class="buy-btn">Add to Cart</a>
<?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
</html>