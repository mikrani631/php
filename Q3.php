<?php
// Function to convert minutes to seconds
function minutesToSeconds($minutes) {
    return $minutes * 60;
}

// Example usage
$minutes = 5;
$seconds = minutesToSeconds($minutes);

echo "Minutes: " . $minutes . "<br>";
echo "Seconds: " . $seconds;
?>