<?php
session_start(); // Starts the session to remember the user

// --- 1. Database Connection ---
$host = "localhost";
$user = "root";      // Default XAMPP username
$pass = "";          // Default XAMPP password is empty
$db   = "ecommerce_db"; // The database we just created

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- 2. Login Logic ---
$message = ""; // Variable to store error or success messages

if (isset($_POST['login_btn'])) {
    // Get data from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Protect against basic hacking (SQL Injection)
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // Check if user exists in database
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        // SUCCESS!
        $_SESSION['username'] = $username; // Remember the user
        header("Location: index.php"); // Redirect to the main page
        exit();
    } else {
        // FAIL
        $message = "❌ Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Commerce</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        h2 { color: #333; margin-bottom: 20px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .error-msg { color: red; margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login</h2>
        
        <?php if($message): ?>
            <p class="error-msg"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <br>
            <input type="password" name="password" placeholder="Password" required>
            <br>
            <button type="submit" name="login_btn">Login</button>
        </form>
    </div>

</body>
</html>