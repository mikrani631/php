<?php
// function sum(){
// $a = 60;
// $b = 90;
// return $a+$b;
// }

// function sum($a,$b){
// return $a+$b;
// }

function sum(){
$total_arguments = func_num_args();
$sum = 0;
for ($i=0; $i < $total_arguments; $i++) {
$sum += func_get_arg($i);
}
return $sum;
}

echo "Sum is " . sum(50,90);
echo "Sum is " . sum(20,45,40,34);

?>