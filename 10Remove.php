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

// Delete data
$sql = "DELETE FROM bookstore WHERE isbn = '9781234567890'";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Book deleted successfully.";
    } else {
        echo "No matching book found to delete.";
    }
} else {
    echo "Error deleting book: " . $conn->error;
}

$conn->close();
?>