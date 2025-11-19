<?php
function carsNeeded($n) {
    $capacity = 5; // 4 passengers + 1 driver
    return ceil($n / $capacity);
}

// Example usage
echo "People: 5 → Cars needed: " . carsNeeded(5) . "\n";   // 1
echo "People: 11 → Cars needed: " . carsNeeded(11) . "\n"; // 3
echo "People: 18 → Cars needed: " . carsNeeded(18) . "\n"; // 4
?>