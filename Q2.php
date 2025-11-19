<?php
// Define PI as a constant
define("PI", 3.14159);

// Take radius input (for simplicity using form or fixed value)
// Example with fixed value:
$radius = 5;  

// Calculate area of circle
$area = PI * $radius * $radius;

// Display result
echo "Radius of circle: " . $radius . "<br>";
echo "Area of circle: " . $area;
?>