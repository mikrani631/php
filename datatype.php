<?php
//php has implicit assignment of data types
//integer
$age = 30;
echo gettype($age);
echo '<br />';
//double
$weight = 60.5;
echo gettype($weight);
echo '<br />';
//boolean
$married = true;
echo gettype($married);
echo '<br />';
//null
$study = null;
echo gettype($study);
echo '<br />';
//resources
$f = fopen('hello.php','r');
echo gettype($f);
echo '<br />';
//array
$students = ['Aarju','Nisha','Rita'];
echo gettype($students);
echo '<br />';
//object
class Student{
}
$ram = new Student();
echo gettype($ram);
echo '<br />';
//string
$Aarju = "Aarju Mikrani";
echo gettype($Aarju);
echo '<br />';
?>