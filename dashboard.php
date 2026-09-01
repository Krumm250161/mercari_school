<?php
session_start();
include 'config.php';

// 1. Kick the user out if they aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// 2. Handle Item Deletion Request (For items owned by user)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Securely delete only if the item belongs to the logged-in user
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    
    if ($stmt->execute()) {
        $message = "Listing successfully removed!";
    } else {
        $message = "Error: Could not delete the listing.";
    }
    $stmt->close();
}

// 3. Fetch only this specific user's store listings
$stmt = $conn->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - School Mercari</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; }
        header { background: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        header h1 { margin: 0; color: #333; font-size: 24px; }
        header a { color: #333; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .alert { color: green; font-weight: bold; margin-bottom: 20px; }
        
        /* Dashboard Item Rows layout */
        .listing-item { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
        .listing-info { display: flex; align-items: center; gap: 20px; }
        .listing-info img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
        .listing-title { font-size: 18px; font-weight: bold; margin: 0; }
        .listing-price { color: #ff3366; font-weight: bold; margin-top: 5px; }
        
        .delete-btn { background: #ff3333; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; font-size: 14px; text-align: center; }
        .delete-btn:hover { background: #cc0000; }
        .remove-btn { background: #666; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; font-size: 14px; text-align: center; }
        .remove-btn:hover { background: #444; }
    </style>
</head>
<body>

    <header>
        <h1>🎒 My Dashboard (Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!)</h1>
        <div style="display: flex; gap: 20px;">
            <a href="index.php">← Back to Marketplace</a>
            <a href="logout.php" style="color: #666; font-weight: normal;">Log Out</a>
        </div>
    </header>

    <div class="container">
        <?php if(!empty($message)) echo "<p class='alert'>$message</p>"; ?>

        <h2>Your Store Listings</h2>
        <div class="listings-list">
            <?php 
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='listing-item'>";
                    echo "    <div class='listing-info'>";
                    echo "        <img src='uploads/" . $row['image_name'] . "' alt='Product Image'>";
                    echo "        <div>";
                    echo "            <p class='listing-title'>" . htmlspecialchars($row['title']) . "</p>";
                    echo "            <p class='listing-price'>¥" . number_format($row['price'], 0) . "</p>";
                    echo "        </div>";
                    echo "    </div>";

                    // 1. Open a container to hold both buttons side-by-side
echo "<div style='display: flex; gap: 10px; align-items: center;'>";

// 2. ✏️ THE NEW EDIT BUTTON
echo "   <a href='edit_product.php?id=" . $row['id'] . "' style='background: #333; color: white; text-decoration: none; padding: 6px 14px; border-radius: 4px; font-weight: bold; font-size: 14px;'>Edit</a>";

// 3. 🗑️ YOUR ORIGINAL WORKING DELETE BUTTON
echo "   <a href='dashboard.php?delete_id=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"Are you sure you want to completely delete this listing from the store?\");'>Delete</a>";

// 4. Close the button container
echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color:#777; font-style:italic;'>You haven't listed any items for sale yet.</p>";
            }
            $stmt->close();
            ?>
        </div>

        <hr style="border:0; border-top: 1px solid #ddd; margin: 40px 0;">

        <h2>❤️ My Wishlist</h2>
        <div class="listings-list">
            <?php 
            // Fetch all products favorited by this user using a structural SQL JOIN matching tables
            $wish_stmt = $conn->prepare("
                SELECT products.* FROM favorites 
                JOIN products ON favorites.product_id = products.id 
                WHERE favorites.user_id = ? 
                ORDER BY favorites.id DESC
            ");
            $wish_stmt->bind_param("i", $user_id);
            $wish_stmt->execute();
            $wish_result = $wish_stmt->get_result();

            if ($wish_result->num_rows > 0) {
                while($row = $wish_result->fetch_assoc()) {
                    echo "<div class='listing-item'>";
                    echo "    <div class='listing-info'>";
                    echo "        <img src='uploads/" . $row['image_name'] . "' alt='Product Image'>";
                    echo "        <div>";
                    echo "            <p class='listing-title'><a href='product.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit;'>" . htmlspecialchars($row['title']) . "</a></p>";
                    echo "            <p class='listing-price'>$" . number_format($row['price'], 2) . "</p>";
                    echo "        </div>";
                    echo "    </div>";
                    // Send to favorite_action.php which toggles the item off if clicked again!
                    echo "    <a href='favorite_action.php?product_id=" . $row['id'] . "' class='remove-btn'>Remove</a>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color:#777; font-style:italic;'>Your wishlist is empty. Browse the marketplace to add items!</p>";
            }
            $wish_stmt->close();
            ?>
        </div>
    </div>

</body>
</html>