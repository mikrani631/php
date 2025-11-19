<?php
try{
    $id= $_GET['id'];
    $connect = new mysqli('localhost','root','','pkmc_2080_weba');
    $sql = "select * from students where id=$id";
    //execute query and retrive result object
    $result = $connect->query($sql);
    if ($result->num_rows != 1) {
        die('Invalid student Id');
    }
    $student = $result->fetch_assoc();
   //extract array key value into variable with value
    extract($student);
}catch(Exception $ex){
    die('Error: ' . $ex->getMessage());
}
//check form submission event
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $err = [];
    //check empty data for name field
    if (isset($_POST['name']) && !empty($_POST['name'])
     && trim($_POST['name'])){
        $name = $_POST['name'];
    } else  {
        $err['name'] =   "Enter your name";
    }
    if (isset($_POST['email']) && !empty($_POST['email']) 
    && trim($_POST['email'])){
        $email =  $_POST['email'];
    } else  {
        $err['email'] = "Enter your email";
    }

    if (isset($_POST['dob']) && !empty($_POST['dob']) 
    && trim($_POST['dob'])){
        $dob =  $_POST['dob'];
    } else  {
        $err['dob'] = "Choose your dob";
    }

    if (isset($_POST['phone']) && !empty($_POST['phone']) 
    && trim($_POST['phone'])){
        $phone =  $_POST['phone'];
    } else  {
        $err['phone'] = "Choose your phone";
    }

    if (isset($_POST['course']) && !empty($_POST['course']) && trim($_POST['course'])){
        $course =  $_POST['course'];
    } else  {
        $err['course'] = "Choose your course";
    }

    if (count($err) == 0) {
       //process your data
      // $connect = new mysqli(host,db username,db password,dbname);
      try {
        //database connection
        $connect = new mysqli('localhost','root','','pkmc_2080_weba');
        //integrate user entered data into sql query
        $sql = "update students set name='$name',email='$email',dob='$dob',course='$course',phone='$phone' where id=$id";
        //execute query
        $connect->query($sql);
        //check update state
        if ($connect->affected_rows == 1) {
            echo 'Student updated Successfully';
        }
      } catch (Exception $ex) {
        die('Error' . $ex->getMessage());
      }
       
    }
    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Students</title>
</head>
<body>
    <h1>Edit Students</h1>
    <form action="" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" 
        value="<?php echo isset($name)?$name:'' ?>">
        <?php echo isset($err['name'])?$err['name']:'' ?>
        <br />
        <label for="email">Email</label>
        <input type="text" name="email" 
        value="<?php echo isset($email)?$email:'' ?>">
        <?php echo isset($err['email'])?$err['email']:'' ?>
        <br />
        <label for="dob">Date of Birth</label>
        <input type="date" name="dob" 
        value="<?php echo isset($dob)?$dob:'' ?>">
        <?php echo isset($err['dob'])?$err['dob']:'' ?>
        <br />
        <label for="phone">Phone</label>
        <input type="text" name="phone" 
        value="<?php echo isset($phone)?$phone:'' ?>">
        <?php echo isset($err['phone'])?$err['phone']:'' ?>
        <br />
        <label for="course">Course</label>
        <input type="text" name="course" value="<?php echo isset($course)?$course:'' ?>">
        <?php echo isset($err['course'])?$err['course']:'' ?>
        <br />
         <br />
        <input type="submit" name="update" value="Update">
    </form>
</body>
</html>
