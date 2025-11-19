<pre>
<?php

if  ($_SERVER['REQUEST_METHOD']=='POST'){
    $err=[];
     //check empty data for name field
    if(isset($_POST['name']) &&!empty($_P0ST['name'])&& trim($_POST['name'])) {
        $Nmae = $_post['name'];
        } else{
            $err['name']='Enter your name';
        }
        if  ($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['address']) && !empty($_P0ST['addresss'])&& trim($_POST['address'])) {
        $address = $_POST['address'];
        } else{
              $err['address'] ='Enter your address';
        }
    }
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Form Validation </h1>
    <!--
    two types of form validation :
        client server side:html, javascript
        server side validation : php
        steps for php validation on form 
        -Add action attribute inside opening form tag 
        :location to send form data
        -Add method attribute inside opening form tag
        :process
        -Add name attribute inside each form control
        :works  as an associative array key for data extration
    -->
        <Form action = ""method="POST" >
            <label for="name">Name</labe>
            <input type="text" id="name"
            value="<?php echo isset ($name)?$name: ''?>">
          <?php echo isset($err['name'])?$err['name']:''?>
            <br>
            <label for="address">Address</labe>
            <input type="text" id="address" 
            value="<?php echo isset ($address)?$address: ''?>">
             <?php echo isset($err['address'])?$err['address']:''?>
    </br>
    <br>
               <label for="gender">Gender</label>
                <input type="radio" name="Gender" value="m" >MALE
                <input type="radio" name="Gender" value="f" >FEMALE
                 <br>
         <input type="submit" Value="Regiter" name= "register">
    </form>
</body>
</html>