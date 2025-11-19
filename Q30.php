<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['profile_image'])) {
        $file = $_FILES['profile_image'];

        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileTmp = $file['tmp_name'];
        $fileError = $file['error'];

        // Allowed file extensions
        $allowedExt = ['png', 'jpg', 'jpeg'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExt)) {
            $message = "Error: Only PNG and JPEG files are allowed.";
        } elseif ($fileSize > 512000) { // 500 KB = 512000 bytes
            $message = "Error: File size must be less than 500 KB.";
        } elseif ($fileError !== 0) {
            $message = "Error: There was a problem uploading your file.";
        } else {
            // Upload directory
            $uploadDir = "profile_images/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Optional: Rename file to avoid duplicates
            $newFileName = uniqid("profile_", true) . "." . $fileExt;
            $uploadPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $message = "Profile image uploaded successfully!";
            } else {
                $message = "Error: Failed to move uploaded file.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Profile Image</title>
    <style>
        body { font-family: Arial; }
        form { width: 400px; margin: 50px auto; }
        input[type=file], input[type=submit] {
            width: 100%; padding: 8px; margin: 5px 0;
        }
        .message { margin-top: 10px; color: red; }
    </style>
</head>
<body>

<h2>Upload Your Profile Image</h2>
<form method="post" enctype="multipart/form-data">
    <label>Select Image (PNG/JPEG, max 500 KB):</label>
    <input type="file" name="profile_image" required>
    <input type="submit" value="Upload">
</form>

<div class="message">
    <?php if (!empty($message)) echo $message; ?>
</div>

</body>
</html>