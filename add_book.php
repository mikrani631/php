<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "library");

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Handle form submission
if (isset($_POST['submit'])) {
    // Get and sanitize input
    $title = $conn->real_escape_string($_POST['title']);
    $publisher = $conn->real_escape_string($_POST['publisher']);
    $author = $conn->real_escape_string($_POST['author']);
    $edition = $conn->real_escape_string($_POST['edition']);
    $no_of_page = (int)$_POST['no_of_page'];
    $price = (float)$_POST['price'];
    $publish_date = $_POST['publish_date'];
    $isbn = $conn->real_escape_string($_POST['isbn']);

    // Insert query
    $sql = "INSERT INTO books (title, publisher, author, edition, no_of_page, price, publish_date, isbn)
            VALUES ('$title', '$publisher', '$author', '$edition', $no_of_page, $price, '$publish_date', '$isbn')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Book added successfully.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>
    <h2>Add New Book</h2>
    <form method="post">
        Title: <input type="text" name="title" required><br><br>
        Publisher: <input type="text" name="publisher" required><br><br>
        Author: <input type="text" name="author" required><br><br>
        Edition: <input type="text" name="edition"><br><br>
        Number of Pages: <input type="number" name="no_of_page" required><br><br>
        Price: <input type="number" step="0.01" name="price" required><br><br>
        Publish Date: <input type="date" name="publish_date" required><br><br>
        ISBN: <input type="text" name="isbn" required><br><br>
        <input type="submit" name="submit" value="Add Book">
    </form>
</body>
</html>