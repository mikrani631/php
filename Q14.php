<?php
function findIndex($arr, $str) {
    foreach ($arr as $index => $value) {
        if ($value === $str) {
            return $index; // return index if found
        }
    }
    return -1; // return -1 if not found
}

// Example usage
$fruits = ["apple", "banana", "mango", "orange"];

echo "Index of 'mango': " . findIndex($fruits, "mango") . "\n";
echo "Index of 'grape': " . findIndex($fruits, "grape") . "\n";
?>