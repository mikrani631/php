<pre>
<?php
$students =[
          [ 'name' => 'Aarju','Roll' =>'13','web' => '85','DSA' =>'60','stat' =>'45','OOP' =>'55','SAD' =>'66' ],
          [ 'name' => 'Radhika','Roll' =>'14','web' => '50','DSA' =>'50','stat' =>'49','OOP' =>'40','SAD' =>'60' ],
          [ 'name' => 'Frozi','Roll' =>'15','web' => '60','DSA' =>'70','stat' =>'55','OOP' =>'60','SAD' =>'70' ],
          [ 'name' => 'sushmita','Roll' =>'16','web' => '55','DSA' =>'66','stat' =>'37','OOP' =>'75','SAD' =>'83' ],
          [ 'name' => 'Rasmi','Roll' =>'17','web' => '85','DSA' =>'68','stat' =>'45','OOP' =>'68','SAD' =>'74' ],
          [ 'name' => 'Alisha','Roll' =>'18','web' => '45','DSA' =>'75','stat' =>'85','OOP' =>'63','SAD' =>'81' ],
          [ 'name' => 'Raziya','Roll' =>'19','web' => '52','DSA' =>'80','stat' =>'45','OOP' =>'44','SAD' =>'66' ],
          [ 'name' => 'Mikrani','Roll' =>'20','web' => '66','DSA' =>'35','stat' =>'40','OOP' =>'56','SAD' =>'55' ],
          
]
?>
     print_r($students);
?>
<table border = "1"  width= "50%">
    <tr>
        <th>SN</th>
        <th>name</th>
        <th>Roll</th>
        <th>web</th>
        <th>DSA</th>
        <th>stat</th>
        <th>OOP</th>
        <th>SAD</th>
         <th>total</th>
          <th>Result</th>
           <th>Percentage</th>
    <?php foreach($students as $key => $students)
        $total=$["web"]+$sutudent ['DSA']+$sutudent ['stat']+$sutudent ['OOP']+$sutudent ['SAD'];        $percentage= ($total>=200) ? ($total / 5):'**';
        $percentage = ($total >= 200) ? ($total / 5) : '**';
    $result = (is_numeric($percentage) && $percentage >= 40) ? 'pass
        ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $sutudent['name']; ?></td>  
             <td><?php echo $sutudent['Roll']; ?></td>  
              <td><?php echo $sutudent['web']; ?></td>  
               <td><?php echo $sutudent['DSA']; ?></td>  
                <td><?php echo $sutudent['stat']; ?></td>  
                 <td><?php echo $sutudent['OOP']; ?></td>  
                  <td><?php echo $sutudent['SAD']; ?></td> 
                  <td><?php echo $total; ?></td>
                  <td><?php echo ($percentage)  number_format($percentage, 2) . '%' : '**'; ?>?></td>
                  <td><?php echo $result; ?></td>
    
           
             </tr>
    <?php } ?>
    </table>
