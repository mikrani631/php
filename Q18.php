<?php
function diff51($n) {
    $diff = abs($n - 51);  // absolute difference
    if ($n > 51) {
        return 3 * $diff;  // triple if n > 51
    } else {
        return $diff;
    }
}

// Example usage
echo "n = 30 → " . diff51(30) . "\n";  // 21
echo "n = 51 → " . diff51(51) . "\n";  // 0
echo "n = 70 → " . diff51(70) . "\n";  // 57
?>