<?php
// Predefined username and password
$correctUsername = "admin";
$correctPassword = "12345";

// Initialize message
$message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $correctUsername && $password === $correctPassword) {
        $message = "Login successful! Welcome, $username.";
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
    <style>
        body { font-family: Arial; }
        form { width: 300px; margin: 50px auto; }
        input[type=text], input[type=password] {
            width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box;
        }
        input[type=submit] { padding: 8px 16px; }
        .message { color: red; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Login Form</h2>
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

</body>
</html>