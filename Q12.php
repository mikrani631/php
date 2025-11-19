<?php
// Recursive function to find string length
function stringLength($str, $index = 0) {
    // Base case: if index reaches end of string
    if (!isset($str[$index])) {
        return 0;
    }
    // Recursive case
    return 1 + stringLength($str, $index + 1);
}

// Example usage
$str = "HelloWorld";
echo "Length of string is: " . stringLength($str);
?>