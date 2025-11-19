<?php
function largestNumber($a, $b, $c) {
    if ($a >= $b && $a >= $c) {
        return $a;
    } elseif ($b >= $a && $b >= $c) {
        return $b;
    } else {
        return $c;
    }
}

// Example usage
echo "Largest of (10, 20, 15): " . largestNumber(10, 20, 15) . "\n"; // 20
echo "Largest of (30, 25, 30): " . largestNumber(30, 25, 30) . "\n"; // 30
echo "Largest of (5, 5, 5): " . largestNumber(5, 5, 5) . "\n";       // 5
?>