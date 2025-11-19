<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname="project";

$error = '';
$success = '';

/*
//creating connection
$conn = mysqli_connect($servername, $username, $password, $dbname); 

//connection banyo ki banena check
if (!$conn) {
    die("Connection failed". mysqli_connect_error());
}


//creating table because we have already created db named project
$sql ="CREATE TABLE lab_auth (
id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL UNIQUE,
email VARCHAR(50) NOT NULL UNIQUE,
password_hash VARCHAR(255) NOT NULL,
phone VARCHAR(50) NOT NULL,
gender VARCHAR(20) NOT NULL
)";

// table create vayo vayena checking 
if (mysqli_query($conn, $sql)) {
    echo "Table created.";
} else { 
    echo "Not created ". mysqli_error($conn);
}
mysqli_close($conn);
*/

//TO TAKE DATA FROM USER AND PUT IN DB.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password_hash = $_POST['password_hash'] ??'';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ??'';
    $gender = $_POST['gender'] ?? '';

//Yedi empty field submit garyo vane error show
if(empty ($username) || empty($password_hash) || empty($phone) || empty ($email) || empty ($gender)) {
    $error = "please enter every field.";
} else { 
    //connect garne db ma 
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    //connection vayoki nai checking
    if (!$conn){
        die("Connection fail vayo.". mysqli_connect_error());
    }

    //connection fail xaina vane
    $sql = "INSERT INTO lab_auth (username, password_hash, phone, email, gender) values ('$username', '$password_hash', '$phone', '$email', '$gender')";

    //data insert vayoki nai checking
    $result = mysqli_query($conn, $sql); 
    if ($result) {
        $success = "Data inserted in table.";
    }
    else { 
        $error = "Data not inserted XXXXXX";
    }
    
    //db close gara aba
   mysqli_close($conn);
}
}
?>

<!-----Form bata input lina -->
<html>
    <head>
        <title>Authentication</title>
<!--Internal css use garum-->
<style>
    .form-field {
        background-color: pink;
        width: 220px;
        padding-left: 10px ;

    }
    label{
        display: block;
        padding-bottom: 10px;
        
    }
    #mm {
        padding-top: 5px;
    }
    input {
       background-color: beige;
    }
</style>
    </head>


    <body>
        <form class="form-field" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <h2>Register Yourself</h2>

            <label>Username:</label>
            <input type="text" name="username" value="<?php echo $_SERVER['username'] ?? ''; ?>" >

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $_SERVER['email'] ?? '' ; ?> ">

            <label>Password:</label>
            <input type="password" name="password_hash" >

            <label>Phone:</label>
            <input type="number" name="phone" value="<?php echo $_SERVER['phone'] ?? '' ; ?> ">

            <label>Gender</label>
            <input id="mm" type="radio" name="sex" value="male">Male
            <input id="fm"type="radio" name="sex" value="female">Female <br />

            <p>Already have an account? <a href="6Login.php" >Login</a></p>

            <input type="submit" value="Register" />
            <input type="reset" value="Clear" onClick="window.location.href=window.location.href;" />

        </form>
    </body>
</html>