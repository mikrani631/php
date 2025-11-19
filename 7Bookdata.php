<?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'project';

$conn = new mysqli($servername, $username, $password, $dbname );
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//$conn -> query("CREATE DATABASE bookstore");

/*SQL to create table
$sql = "CREATE TABLE bookstore (
id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(30) NOT NULL,
publisher VARCHAR(50) NOT NULL,
author VARCHAR(50) NOT NULL,
editionn VARCHAR(50) NOT NULL,
no_of_page INT,
price DECIMAL(10,2),
publish_date DATE,
isbn VARCHAR(20) UNIQUE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table bookstore created successfully.";
} else {    
    echo "Error creating table.";
}
*/

//Nothing can be retrieved and displayed if the table is empty so inserting few data
$sql = "INSERT INTO bookstore (title, publisher, author,editionn, no_of_page, price,publish_date, isbn) VALUES 
    ('The Alchemist', 'Paulo Coelho','paulo coelho', 'first edition',394, 90.34,'1949-06-08',  '9289102839403'),
    ('Alchemist', 'Paulo Coelho',' coelho', 'second edition',477, 56.00,'1949-06-08',  '9780525639273'),
    ('chemist', 'Paulo Coelho','paulo ', 'last edition',654, 400.7,'1949-06-08',  '9781234567890')";

if ($conn->query($sql) === TRUE) {
    echo "Books inserted successfully.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn ->close();
?>