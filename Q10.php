<?php
// Function to compare the lengths of two strings
function compareStringLengths($str1, $str2) {
    return strlen($str1) === strlen($str2);
}

// Example usage
$string1 = "Aarju";
$string2 = "Mikrani";

$result = compareStringLengths($string1, $string2);

echo "String 1: " . $string1 . "<br>";
echo "String 2: " . $string2 . "<br>";
echo "Are lengths equal? " . ($result ? "True" : "False");
?>