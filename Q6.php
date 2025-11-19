<?php
// Function to convert years to days
function ageInDays($years) {
    return $years * 365;
}

// Example usage
$years = 19;
$days = ageInDays($years);

echo "Age in years: " . $years . "<br>";
echo "Age in days: " . $days;
?>