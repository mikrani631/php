<?php
function addIf($str) {
    // Check if the string already starts with "if"
    if (substr($str, 0, 2) === "if") {
        return $str;
    } else {
        return "if " . $str;
    }
}

// Sample Input / Output
echo addIf("if else") . "\n"; // if else
echo addIf("else") . "\n";    // if else
echo addIf("if") . "\n";      // if
?>