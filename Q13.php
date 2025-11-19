<?php
function calculateArea($base, $height, $shape) {
    $shape = strtolower($shape); // handle case-insensitivity

    if ($shape === "triangle") {
        return 0.5 * $base * $height;
    } elseif ($shape === "parallelogram") {
        return $base * $height;
    } else {
        return "Invalid shape. Please enter 'triangle' or 'parallelogram'.";
    }
}

// Example usage
echo "Triangle area: " . calculateArea(10, 5, "triangle") . "\n";
echo "Parallelogram area: " . calculateArea(10, 5, "parallelogram") . "\n";
?>