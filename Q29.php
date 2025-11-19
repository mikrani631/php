<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['cv'])) {
        $file = $_FILES['cv'];

        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileTmp = $file['tmp_name'];
        $fileError = $file['error'];

        // Allowed file extensions
        $allowedExt = ['pdf', 'doc', 'docx'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExt)) {
            $message = "Error: Only PDF and DOC/DOCX files are allowed.";
        } elseif ($fileSize > 1048576) { // 1 MB = 1048576 bytes
            $message = "Error: File size must be less than 1 MB.";
        } elseif ($fileError !== 0) {
            $message = "Error: There was a problem uploading your file.";
        } else {
            // Upload directory
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $uploadPath = $uploadDir . basename($fileName);

            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $message = "CV uploaded successfully!";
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
    <title>Upload CV</title>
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

<h2>Upload Your CV</h2>
<form method="post" enctype="multipart/form-data">
    <label>Select CV (PDF/DOC/DOCX, max 1MB):</label>
    <input type="file" name="cv" required>
    <input type="submit" value="Upload">
</form>

<div class="message">
    <?php if (!empty($message)) echo $message; ?>
</div>

</body>
</html>