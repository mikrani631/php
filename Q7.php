<?php
// Function to calculate power
function calculatePower($voltage, $current) {
    return $voltage * $current;
}

// Example usage
$voltage = 220;  // in volts
$current = 5;    // in amperes
$power = calculatePower($voltage, $current);

echo "Voltage: " . $voltage . " V<br>";
echo "Current: " . $current . " A<br>";
echo "Power: " . $power . " W";
?>