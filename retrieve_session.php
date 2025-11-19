<?php
session_start(); // Start or resume session

if (isset($_SESSION['user_id']) && isset($_SESSION['user_name'])) {
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "User Name: " . $_SESSION['user_name'];
} else {
    echo "No session data found.";
}
?>