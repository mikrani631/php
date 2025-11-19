<?php
$err = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//process form if method is post
if (isset($_POST['name']) && !empty($_POST['name']) &&
trim($_POST['name'])) {
$name = $_POST['name'];
} else {
$err['name'] = "Enter name";
}
if (isset($_POST['username']) && !empty($_POST['username']) &&
trim($_POST['username'])) {
$username = $_POST['username'];
} else {
$err['username'] = "Enter username";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Validation</title>
<style>
.require {
color:red;
}
</style>
</head>
<body>
<h1>Register Form</h1>
<form action="" method="post">
<label for="name">Name <span class="require">*</span></label>
<input type="text" name="name" placeholder="Enter name"
value="<?php echo isset($name)?$name:'' ?>" />
<?php echo isset($err['name'])?$err['name']:'' ?>
<br />
<label for="name">Username <span class="require">*</span></label>
<input type="text" name="username" placeholder="Enter username"
value="<?php echo isset($username)?$username:'' ?>" />
<?php echo isset($err['username'])?$err['username']:'' ?>
<br />
<button type="submit">Register</button>
</form>
</body>
</html>