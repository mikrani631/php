<?php
function upperLastThree($str) {
    $length = strlen($str);

    if ($length < 3) {
        return strtoupper($str);
    } else {
        $start = substr($str, 0, $length - 3);
        $lastThree = substr($str, -3);
        return $start . strtoupper($lastThree);
    }
}

// Web output with <br>
echo upperLastThree("Nepal") . "<br>";
echo upperLastThree("Npl") . "<br>";
echo upperLastThree("Bca") . "<br>";
echo upperLastThree("Bachelor") . "<br>";
?>