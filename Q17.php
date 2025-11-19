<?php
function computeSum($a, $b) {
    if ($a === $b) {
        return 3 * ($a + $b);  // triple the sum if same
    } else {
        return $a + $b;        // normal sum
    }
}

// Example usage
echo "Sum of (5, 10): " . computeSum(5, 10) . "\n";   // 15
echo "Sum of (7, 7): " . computeSum(7, 7) . "\n";     // 42
?>