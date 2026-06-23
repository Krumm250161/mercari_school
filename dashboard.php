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

// 2. Handle Item Deletion Request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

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

// 3. Fetch only this specific user's listings
$stmt = $conn->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - LockerFlip</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; }
        header { background: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        header h1 { margin: 0; color: #333; }
        header a { color: #333; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .alert { color: green; font-weight: bold; margin-bottom: 20px; }
        
        /* Dashboard Item Rows layout */
        .listing-item { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
        .listing-info { display: flex; align-items: center; gap: 20px; }
        .listing-info img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
        .listing-title { font-size: 18px; font-weight: bold; margin: 0; }
        .listing-price { color: #ff3366; font-weight: bold; margin-top: 5px; }
        .delete-btn { background: #ff3333; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; font-size: 14px; }
        .delete-btn:hover { background: #cc0000; }
    </style>
</head>
<body>

    <header>
        <h1>🎒 My Dashboard</h1>
        <div style="display: flex; gap: 20px;">
            <a href="index.php">← Back to Marketplace</a>
            <a href="logout.php" style="color: #666; font-weight: normal;">Log Out</a>
        </div>
    </header>

    <div class="container">
        <h2>Your Store Listings</h2>
        
        <?php if(!empty($message)) echo "<p class='alert'>$message</p>"; ?>

        <div class="listings-list">
            <?php 
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='listing-item'>";
                    echo "    <div class='listing-info'>";
                    echo "        <img src='uploads/" . $row['image_name'] . "' alt='Product Image'>";
                    echo "        <div>";
                    echo "            <p class='listing-title'>" . htmlspecialchars($row['title']) . "</p>";
                    echo "            <p class='listing-price'>$" . number_format($row['price'], 2) . "</p>";
                    echo "        </div>";
                    echo "    </div>";
                    // Delete action link passing the listing ID to the query string
                    echo "    <a href='dashboard.php?delete_id=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"Are you sure you want to remove this item?\")'>Delete</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>You haven't listed any items for sale yet.</p>";
            }
            $stmt->close();
            ?>
        </div>
    </div>

</body>
</html>