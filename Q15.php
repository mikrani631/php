<?php
function getValueByIndex($arr, $index) {
    if (isset($arr[$index])) {
        return $arr[$index];
    } else {
        return "Index out of range!";
    }
}

// Example usage
$colors = ["red", "green", "blue", "yellow"];

echo "Value at index 2: " . getValueByIndex($colors, 2) . "\n";   // blue
echo "Value at index 5: " . getValueByIndex($colors, 5) . "\n";   // Index out of range!
?>
