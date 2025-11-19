<?php
session_start(); // Start the session

// Store session data
$_SESSION['user_id'] = 101;
$_SESSION['user_name'] = "Aarju Mikrani";

echo "Session data has been stored.";
?>