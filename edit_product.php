<?php
session_start();
include 'config.php';

// Protect the page: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

// Fetch the existing item details, ensuring it belongs to the logged-in user
$query = "SELECT * FROM products WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $product_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// If product doesn't exist or doesn't belong to the user, boot them out
if (!$product) {
    header("Location: dashboard.php");
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $price = intval($_POST['price']);
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Update query
    $update_query = "UPDATE products SET title = ?, price = ?, description = ?, status = ? WHERE id = ? AND user_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sissii", $title, $price, $description, $status, $product_id, $user_id);
    
    if ($update_stmt->execute()) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Failed to update item information.";
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - LockerFlip</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 20px; }
        .form-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #333; }
        label { display: block; margin: 15px 0 5px; font-weight: bold; color: #555; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; resize: vertical; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .save-btn { background: #ff3366; color: white; border: none; padding: 12px 20px; border-radius: 4px; font-weight: bold; cursor: pointer; flex: 1; }
        .save-btn:hover { background: #e02d5a; }
        .cancel-btn { background: #ccc; color: #333; text-decoration: none; text-align: center; padding: 12px 20px; border-radius: 4px; font-weight: bold; flex: 1; }
        .cancel-btn:hover { background: #bbb; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>✏️ Edit Product Details</h2>
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Product Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($product['title']); ?>" required>

        <label>Price (¥)</label>
        <input type="number" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" step="1" required>

        <label>Description</label>
        <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

        <label>Listing Status</label>
        <select name="status">
            <option value="available" <?php echo ($product['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
            <option value="sold" <?php echo ($product['status'] === 'sold') ? 'selected' : ''; ?>>Sold Out</option>
        </select>

        <div class="btn-group">
            <button type="submit" class="save-btn">Save Changes</button>
            <a href="dashboard.php" class="cancel-btn">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>