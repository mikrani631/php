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

// Retrieve data fetching data
$sql = "SELECT id, title, author, publisher, author, editionn, no_of_page, price, publish_date, isbn FROM bookstore";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output each row
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"] ;
        echo "Title: " . $row["title"] ;
         echo "Publisher: " . $row["publisher"] ;
        echo "Author: " . $row["author"] ;
         echo "Edition: " . $row["editionn"] ;
          echo "No of pages: " . $row["no_of_page"] ;
        echo "Price: " . $row["price"] . "<br>";
         echo "Published date: " . $row["publish_date"] ;
          echo "ISBN: " . $row["isbn"] ;
    }
} else {
    echo "No books found table is empty.";
}

$conn->close();
?>