<?php
include 'config.php';

// 1. Get the ID from the URL (e.g., product.php?id=5)
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

   // Fetch the specific product and join it with the users table to get the seller's name
    $stmt = $conn->prepare("
        SELECT products.*, users.username 
        FROM products 
        JOIN users ON products.user_id = users.id 
        WHERE products.id = ?
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if the product actually exists
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        die("Product not found!");
    }
    $stmt->close();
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
                <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
                <h3>Description</h3>
                <p class="description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <a href="#" class="buy-btn" onclick="alert('Thank you for your purchase! (Project simulation)')">Purchase Item</a>
        </div>
    </div>

</body>
</html>