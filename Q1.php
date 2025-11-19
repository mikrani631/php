<?php
// Creating variables with different datatypes
$integerVar = 25;                   // Integer
$floatVar   = 10.75;                // Float
$stringVar  = "Hello, PHP!";        // String
$booleanVar = true;                 // Boolean
$arrayVar   = array("Apple", "Banana", "Cherry"); // Array
$nullVar    = NULL;                 // NULL

// a. Print all the data using echo and print
echo "<h3>Printing with echo and print</h3>";
echo "Integer value: " . $integerVar . "<br>";
echo "Float value: " . $floatVar . "<br>";
echo "String value: " . $stringVar . "<br>";
echo "Boolean value: " . $booleanVar . "<br>"; // true = 1, false = blank
echo "NULL value: " . $nullVar . "<br><br>";

print "Integer value (using print): " . $integerVar . "<br>";
print "Float value (using print): " . $floatVar . "<br>";
print "String value (using print): " . $stringVar . "<br>";
print "Boolean value (using print): " . $booleanVar . "<br>";
print "NULL value (using print): " . $nullVar . "<br><br>";

// b. Display content of array using print_r and var_dump
echo "<h3>Array output</h3>";
echo "Using print_r:<br>";
print_r($arrayVar);
echo "<br><br>Using var_dump:<br>";
var_dump($arrayVar);
echo "<br><br>";

// c. Display result of checking data types
echo "<h3>Checking Data Types</h3>";
echo "Is \$integerVar integer? " . (is_int($integerVar) ? "Yes" : "No") . "<br>";
echo "Is \$floatVar float? " . (is_float($floatVar) ? "Yes" : "No") . "<br>";
echo "Is \$stringVar string? " . (is_string($stringVar) ? "Yes" : "No") . "<br>";
echo "Is \$booleanVar boolean? " . (is_bool($booleanVar) ? "Yes" : "No") . "<br>";
echo "Is \$arrayVar array? " . (is_array($arrayVar) ? "Yes" : "No") . "<br>";
echo "Is \$nullVar NULL? " . (is_null($nullVar) ? "Yes" : "No") . "<br>";
?>