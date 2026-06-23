<?php
session_start(); // Start session tracking
include 'config.php';

// 1. Check if the user is logged in. If not, redirect them to login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// 2. Check if the user clicked the "List Item" button
// Find this part near the top of sell.php:
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $seller_id = $_SESSION['user_id'];
    
    // --- NEW: BACKEND VALIDATION CHECK ---
    if (strlen($title) < 3) {
        $message = "Error: Title is too short!";
    } elseif ($price <= 0) {
        $message = "Error: Price must be a positive number!";
    } elseif (empty($description)) {
        $message = "Error: Description cannot be empty!";
    } else {
        // Only run file uploads if data checks out!
        $target_dir = "uploads/";
        $image_name = time() . "_" . basename($_FILES["product_image"]["name"]); 
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO products (user_id, title, price, description, image_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isdss", $seller_id, $title, $price, $description, $image_name);
            
            if ($stmt->execute()) {
                $message = "Item successfully listed!";
            } else {
                $message = "Database Error: Could not save item.";
            }
            $stmt->close();
        } else {
            $message = "Error: Failed to upload image.";
        }
    } // End validation else
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sell an Item</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; background: #f9f9f9; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background: #ff3366; color: white; border: none; padding: 10px 15px; cursor: pointer; width: 100%; font-size: 16px; }
        .alert { color: green; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>List an Item for Sale</h2>
    
    <?php if(!empty($message)) echo "<p class='alert'>$message</p>"; ?>

    <!-- enctype is required when uploading files via a form -->
    <form action="sell.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="product_image" id="image_input" accept="image/*" required>
    
            <img id="image_preview" src="#" alt="Preview" style="display:none; max-width:100%; max-height:200px; margin-top:10px; border-radius:4px;">
        </div>

        <div class="form-group">
            <label>Item Title</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" id="price_input" step="0.01" min="0.01" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="product_image" accept="image/*" required>
        </div>
        <button type="submit">List Item</button>
    </form>
    
    <p><a href="index.php">← Back to Marketplace</a></p>


    <script>
        // const imageInput = document.getElementById('image_input');
        // const imagePreview = document.getElementById('image_preview');

        // imageInput.onchange = function (evt) {
        //     const [file] = imageInput.files;
        //     if (file) {
        //          // Convert the local file into a temporary viewable URL
        //         imagePreview.src = URL.createObjectURL(file);
        //         imagePreview.style.display = 'block'; // Show the image
        //         }
        //     }

        // Add this logic inside your existing <script> tags in sell.php
    document.querySelector('form').onsubmit = function(e) {
    const titleInput = document.querySelector('input[name="title"]').value.trim();
    const priceInput = parseFloat(document.getElementById('price_input').value);

    if (titleInput.length < 3) {
        alert("The item title must be at least 3 characters long!");
        e.preventDefault(); // Stop the form from submitting
        return false;
    }

    if (priceInput <= 0 || isNaN(priceInput)) {
        alert("Please enter a valid price greater than $0!");
        e.preventDefault(); // Stop the form from submitting
        return false;
    }
};
    </script>
</body>
</html>