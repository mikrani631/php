<?php
function fourCopies($str) {
    if (strlen($str) < 2) {
        return $str;  // return original if length < 2
    } else {
        $front = substr($str, 0, 2);   // first two characters
        return str_repeat($front, 4);  // repeat 4 times
    }
}

// Sample Input / Output
echo fourCopies("C Sharp") . "<br>";  // C C C C  (if space after C expected, adjust)
echo fourCopies("JS") . "<br>";       // JSJSJSJS
echo fourCopies("a") . "<br>";        // a
?>
