<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $phone = trim($_POST['phone']);

    // Validation flags
    $errors = [];

    // Username validation
    if (strlen($username) < 8) {
        $errors[] = "Username must be at least 8 characters long.";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Date of Birth validation
    $dobObj = DateTime::createFromFormat("Y-m-d", $dob);
    $dobValid = $dobObj && $dobObj->format("Y-m-d") === $dob;
    if (!$dobValid) {
        $errors[] = "Invalid Date of Birth format.";
    }

    // Phone validation (assume 10 digits)
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

    // If no errors, save user
    if (empty($errors)) {
        $userData = "$username | $email | $dob | $phone\n";
        file_put_contents("users.txt", $userData, FILE_APPEND);
        $message = "✅ Registration successful! User stored.";
    } else {
        $message = "❌ Errors:<br>" . implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        form { width: 400px; margin: 50px auto; }
        input[type=text], input[type=email], input[type=date] {
            width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box;
        }
        input[type=submit] { padding: 8px 16px; margin-top: 10px; }
        .message { margin-top: 10px; color: red; }
    </style>
</head>
<body>

<h2>User Registration Form</h2>
<form method="post">
    <label>Username (min 8 chars):</label>
    <input type="text" name="username" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Date of Birth:</label>
    <input type="date" name="dob" required>

    <label>Phone (10 digits):</label>
    <input type="text" name="phone" required>

    <input type="submit" value="Register">
</form>

<div class="message">
    <?php if (!empty($message)) echo $message; ?>
</div>

</body>
</html>