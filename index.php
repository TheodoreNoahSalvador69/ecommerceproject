<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ecommerce_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// Fetch all products from the database
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - My Shop</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .product-container { display: flex; gap: 20px; }
        .product-card { 
            border: 1px solid #ddd; 
            padding: 15px; 
            border-radius: 8px; 
            width: 200px; 
            text-align: center; 
        }
        .product-card img { width: 100%; height: 150px; object-fit: cover; }
        .price { color: green; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Welcome to our Shop</h1>
    
    <?php if(isset($_SESSION['username'])): ?>
        <p>Hello, <strong><?php echo $_SESSION['username']; ?></strong>! (<a href="logout.php">Logout</a>)</p>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>

    <hr>

    <h2>Featured Products</h2>
    <div class="product-container">
        <?php
        // This LOOP creates a card for every product in the database
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo '<div class="product-card">';
                // We use a placeholder image for now
                echo '<img src="https://via.placeholder.com/150" alt="Product Image">';
                echo '<h3>' . $row["name"] . '</h3>';
                echo '<p>' . $row["description"] . '</p>';
                echo '<p class="price">$' . $row["price"] . '</p>';
                echo '<button>Add to Cart</button>';
                echo '</div>';
            }
        } else {
            echo "<p>No products found!</p>";
        }
        ?>
    </div>

</body>
</html>
