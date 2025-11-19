<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$err = [];
if ($_FILES['profile']['error'] == 0) {
if ($_FILES['profile']['size'] < 10002400) {
$formats = ['image/png','image/jpeg','image/gif'];
if (in_array($_FILES['profile']['type'] ,$formats)) {
if (move_uploaded_file($_FILES['profile']['tmp_name'],
'uploads/' . $_FILES['profile']['name'])) {
echo 'File upload success';
} else {
$err['profile'] = 'File upload error';
}
} else {
$err['profile'] = 'Invalid file format[required:png,jpeg,gif]';
}
} else {
$err['profile'] = 'File size exceed';
}
} else {
$err['profile'] = 'Upload error';
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File Upload</title>
</head>
<body>
<h1>File Upload Example</h1>
<form action="" method="post" enctype="multipart/form-data">
<label for="profile">Profile</label>
<input type="file" name="profile" />
<?php echo isset($err['profile'])?$err['profile']:''; ?>
<br />
<input type="submit" name="upload" value="File Upload"/>
</form>
</body>
</html>