<?php
// Function to check if a number is divisible by 5
function isDivisibleByFive($number) {
    return $number % 5 === 0;
}

// Example usage
$num = 25;
$result = isDivisibleByFive($num);

echo "Number: " . $num . "<br>";
echo "Is divisible by 5? " . ($result ? "True" : "False");
?>