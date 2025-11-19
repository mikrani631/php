<?php
// Handle storing a cookie
if (isset($_POST['store'])) {
    $username = $_POST['username'];
    // Store cookie for 1 hour (3600 seconds)
    setcookie("username", $username, time() + 3600);
    $message = "✅ Cookie stored successfully.";
}

// Handle destroying the cookie
if (isset($_POST['destroy'])) {
    setcookie("username", "", time() - 3600); // Expire the cookie
    $message = "❌ Cookie destroyed.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Demo</title>
</head>
<body>
    <h2>PHP Cookie Example</h2>

    <!-- Display message -->
    <?php if (isset($message)) echo "<p><strong>$message</strong></p>"; ?>

    <!-- Form to store cookie -->
    <form method="post">
        <label>Enter Username:</label>
        <input type="text" name="username" required>
        <input type="submit" name="store" value="Store Cookie">
    </form>
    <br>

    <!-- Form to destroy cookie -->
    <form method="post">
        <input type="submit" name="destroy" value="Destroy Cookie">
    </form>
    <br>

    <!-- Show stored cookie -->
    <?php
    if (isset($_COOKIE['username'])) {
        echo "<p><strong>Stored Cookie Username:</strong> " . $_COOKIE['username'] . "</p>";
    } else {
        echo "<p>No cookie data available.</p>";
    }
    ?>
</body>
</html>