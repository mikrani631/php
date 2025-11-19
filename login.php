<?php
session_start(); // Start session for login

$host = "localhost";
$user = "root";
$password = ""; // Replace with your MySQL password
$db = "project";

// Connect to MySQL
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get email and password from form
$email = $_POST['email'];
$passwordInput = $_POST['password'];

// Fetch user record by email
$stmt = $conn->prepare("SELECT id, name, password FROM registrations WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($passwordInput, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        echo "Welcome, " . htmlspecialchars($user['name']) . "! You are logged in.";
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "No account found with that email.";
}

$stmt->close();
$conn->close();
?>