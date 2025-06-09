<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$targetDir = "C:/wamp64/www/Glowing/image/tryon/";
$targetFile = $targetDir . "input_image.jpg";

// Ensure directory exists
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Check if file is uploaded properly
if (!isset($_FILES['uploaded_file'])) {
    echo "No file uploaded!";
    exit;
}
$_SESSION['upload_success']=true;
// Debugging: Print file info
print_r($_FILES['uploaded_file']);

// Upload File
if (move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $targetFile)) {
    echo "Upload successful!";
} else {
    echo "Error moving uploaded file!";
}
?>
