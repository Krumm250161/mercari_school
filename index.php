<?php
session_start();
include 'config.php';

// 1. Check if a search term was submitted
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// 2. Adjust SQL query based on whether there is a search term
if (!empty($search)) {
    // Search for titles matching the keyword
    $stmt = $conn->prepare("SELECT * FROM products WHERE title LIKE ? ORDER BY id DESC");
    $search_param = "%" . $search . "%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // No search? Show everything like normal
    $query = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta charset="UTF-8">
    <title>LockerFlip Marketplace</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 0; }
        header { background: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        header h1 { margin: 0; color: #333; }
        
        /* New styling for our search bar component */
        .search-container { flex-grow: 1; max-width: 500px; margin: 0 20px; }
        .search-box { width: 100%; padding: 10px 15px; border: 1px solid #ccc; border-radius: 20px; box-sizing: border-box; font-size: 14px; }
        
        .sell-btn { background: #ff3366; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; }
        .card img { max-width: 100%; height: 180px; object-fit: cover; border-radius: 4px; }
        .card h3 { margin: 10px 0 5px 0; font-size: 18px; color: #333; }
        .card .price { font-weight: bold; color: #ff3366; font-size: 16px; margin: 0; }
    </style>
</head>
<body>

    <header>
        <h1>🎒 LockerFlip</h1>
        
        <div class="search-container">
            <form action="index.php" method="GET">
                <input type="text" name="search" class="search-box" placeholder="Search for items..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>

        <div style="display: flex; align-items: center; gap: 15px;">

        <a href="cart.php" style="text-decoration: none; font-size: 16px; font-weight: bold; color: #333; display: flex; align-items: center; gap: 5px; margin-right: 10px;">
        🛒 Cart (<span style="color: #ff3366;"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>)
        </a>

        

            <?php if(isset($_SESSION['username'])): ?>
                <span style="font-weight: bold; color: #555;">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
    
                <a href="dashboard.php" style="color: #333; text-decoration: none; font-size: 14px; font-weight: bold; border: 1px solid #ccc; padding: 8px 12px; border-radius: 4px;">My Dashboard</a>
    
                <a href="sell.php" class="sell-btn">Sell Something</a>
                <a href="logout.php" style="color: #666; font-size: 14px; text-decoration: none;">Log Out</a>
            <?php else: ?>
                <a href="login.php" style="color: #333; font-weight: bold; text-decoration: none; margin-right: 10px;">Log In</a>
                <a href="register.php" class="sell-btn" style="background-color: #333;">Sign Up</a>
            <?php endif; ?>

            <?php if(isset($_SESSION['username']) && $_SESSION['username'] === 'admin'): ?>
         <a href="admin.php" style="color: #ff3366; font-weight: bold; text-decoration: none; font-size: 14px;">📊 Admin Panel</a>
        <?php endif; ?>


        </div>
    </header>

    <div class="container">
        <h2><?php echo !empty($search) ? "Search Results for '" . htmlspecialchars($search) . "'" : "Recent Listings"; ?></h2>
        
        <?php if(!empty($search)): ?>
            <p><a href="index.php" style="color: #ff3366; text-decoration: none;">← Clear search filters</a></p>
        <?php endif; ?>

        <div class="grid">
            <?php 
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
    $is_sold = ($row['status'] === 'sold');
    
    // If sold, we block the click action, otherwise it links to the details page
    if ($is_sold) {
        echo "<div class='card' style='position: relative; opacity: 0.75;'>";
        // 🔴 Sleek absolute-positioned SOLD OUT Ribbon overlay
        echo "    <div style='position: absolute; top: 10px; left: 10px; background: #ff3333; color: white; font-weight: bold; padding: 4px 10px; border-radius: 4px; font-size: 12px; z-index: 10;'>SOLD OUT</div>";
    } else {
        echo "<a href='product.php?id=" . $row['id'] . "' style='text-decoration: none; color: inherit;'>";
        echo "<div class='card' style='position: relative;'>";
    }
    
    echo "    <img src='uploads/" . $row['image_name'] . "' alt='Product Image'>";
    echo "    <h3>" . htmlspecialchars($row['title']) . "</h3>";
    echo "    <p class='price'>¥" . number_format($row['price'], 0) . "</p>";
    echo "</div>";
    
    if (!$is_sold) {
        echo "</a>";
    }
}
            } else {
                echo "<p>No matching items found. Try searching something else!</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>