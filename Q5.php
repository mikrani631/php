<?php
// Function to calculate area of a triangle
function triangleArea($base, $height) {
    return 0.5 * $base * $height;
}

// Example usage
$base = 2;
$height = 5;
$area = triangleArea($base, $height);

echo "Base of triangle: " . $base . "<br>";
echo "Height of triangle: " . $height . "<br>";
echo "Area of triangle: " . $area;
?>
