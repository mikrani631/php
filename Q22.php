<?php
function addFrontBackThree($str) {
    $front = substr($str, 0, 3);
    return $front . $str . $front;
}

// Sample Input / Output (Web)
echo addFrontBackThree("Python") . "<br>";  // PytPythonPyt
echo addFrontBackThree("JS") . "<br>";      // JSJSJS
echo addFrontBackThree("Code") . "<br>";    // CodCodeCod
?>