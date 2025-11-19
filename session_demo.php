<?php
// Start session
session_start();

// Handle storing session data
if (isset($_POST['store'])) {
    $_SESSION['username'] = $_POST['username'];
    echo "<p style='color:green;'>✅ Session data stored.</p>";
}

// Handle destroying session data
if (isset($_POST['destroy'])) {
    session_unset();  // Remove all session variables
    session_destroy(); // Destroy the session
    echo "<p style='color:red;'>❌ Session destroyed.</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Demo</title>
</head>
<body>
    <h2>PHP Session Example</h2>

    <!-- Form to store data in session -->
    <form method="post">
        <label>Enter Username:</label>
        <input type="text" name="username" required>
        <input type="submit" name="store" value="Store Session">
    </form>
    <br>

    <!-- Form to destroy session -->
    <form method="post">
        <input type="submit" name="destroy" value="Destroy Session">
    </form>
    <br>

    <!-- Display stored session data -->
    <?php
    if (isset($_SESSION['username'])) {
        echo "<p><strong>Session Username:</strong> " . $_SESSION['username'] . "</p>";
    } else {
        echo "<p>No session data available.</p>";
    }
    ?>
</body>
</html>