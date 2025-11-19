<?php
$students = ['Rojina','Ranjita','Sangita'];
echo '<ol>';

for($i=0; $i< count ($students);$i++){
    echo '<li>'  . $students[$i] . ' </li>';
}
echo '</ol>';
//associative array
$info = ['roll' => 20,'course' => 'BCA' ,'name' =>'Rita','address' => 'PKR',
            'temp_address' => 'KTM','phone' => 985454545];
echo 'My roll is ' . $info['roll'];
echo '<br>My name is ' . $info['name'];
echo '<br>My address is ' . $info['address'];
echo '<br>My temp address is ' . $info['temp_address'];
echo '<br>My phone is ' . $info['phone'];
?>