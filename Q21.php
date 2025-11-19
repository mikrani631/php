<?php
function addLastCharFrontBack($str) {
    $lastChar = substr($str, -1); // get the last character
    return $lastChar . $str . $lastChar;
}

// Sample Input / Output
echo addLastCharFrontBack("Red") . "<br>";    // dRedd
echo addLastCharFrontBack("Green") . "<br>";  // nGreenn
echo addLastCharFrontBack("1") . "<br>";      // 111
?>