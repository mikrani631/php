<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Modify data
$sql = "UPDATE bookstore SET price = 24.99 WHERE isbn = '9781234567890'";

if ($conn->query($sql) === TRUE) {
    if($conn -> affected_rows > 0) {
    echo"Book updated successfully.";
} else {
    echo "Error updating book, No matching book data found to update. " . $conn->error;
} 
} 
    else {
    echo "Error modifying book";
}

$conn->close();
?>