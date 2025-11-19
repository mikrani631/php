<pre>
<?php
$students =[
    [ 'name' => 'Ranju','address' => 'KTM',
    'course' => 'BCA','roll' => 20 ,'college' => 'PKMC'],
    [ 'name' => 'Aarju','address' => 'PKR',
    'course' => 'BBM','roll' => 24 ,'college' => 'PKMC'],
    [ 'name' => 'Ayan','address' => 'LPT',
    'course' => 'BCA','roll' => 12 ,'college' => 'PKMC'],
];
print_r($students);
?>
<table border = "1"  width= "50%">
    <?php foreach($students as $key =>$student){
        ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $student['name']; ?></td>  
            <td><?php echo $student['roll']; ?></td>  
            <td><?php echo $student['address']; ?></td>  
            <td><?php echo $student['course']; ?></td>  
            <td><?php echo $student['college']; ?></td>  
             
    </tr>
    <?php } ?>
    </table>
