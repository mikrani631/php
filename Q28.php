<?php
session_start(); // Start session

// Predefined username and password
$correctUsername = "admin";
$correctPassword = "12345";

// Initialize message
$message = "";

// Check if user clicked "Logout"
if (isset($_GET['logout'])) {
    session_destroy();         // Destroy session
    setcookie("username", "", time() - 3600); // Delete cookie
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $correctUsername && $password === $correctPassword) {
        // Set session
        $_SESSION['username'] = $username;

        // Set cookie (valid for 1 hour)
        setcookie("username", $username, time() + 3600);

        $message = "Login successful! Welcome, $username.";
    } else {
        $message = "Invalid username or password!";
    }
}

// Check if already logged in via session or cookie
$loggedInUser = $_SESSION['username'] ?? $_COOKIE['username'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login with Session & Cookie</title>
    <style>
        body { font-family: Arial; }
        form { width: 300px; margin: 50px auto; }
        input[type=text], input[type=password] {
            width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box;
        }
        input[type=submit] { padding: 8px 16px; }
        .message { color: red; margin-top: 10px; }
        .welcome { color: green; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Login Form Session & Cookie</h2>

<?php if ($loggedInUser): ?>
    <div class="welcome">
        Welcome, <?php echo htmlspecialchars($loggedInUser); ?>!<br>
        <a href="?logout=1">Logout</a>
    </div>
<?php else: ?>
    <form method="post" action="">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
    </form>
    <div class="message">
        <?php if (!empty($message)) echo $message; ?>
    </div>
<?php endif; ?>

</body>
</html>