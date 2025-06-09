<?php

$targetDir = "image/tryon/";
$response = "No valid input received.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['uploaded_file']['name'])) {
        $targetFile = $targetDir . "input_image.jpg";

        if ($_FILES['uploaded_file']['error'] !== UPLOAD_ERR_OK) {
            $response = "File upload error: " . $_FILES['uploaded_file']['error'];
        } elseif (!getimagesize($_FILES['uploaded_file']['tmp_name'])) {
            $response = "Uploaded file is not a valid image.";
        } elseif (move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $targetFile)) {
            $response = "File uploaded successfully!";
        } else {
            $response = "File upload failed.";
        }
    } elseif (isset($_POST['model_image'])) {
    
        $modelImageURL = $_POST['model_image']; 
        

        // Get the base directory dynamically
        $backendPath = realpath(__DIR__ . '/../Glowing/Backend');  // Adjust to find "Backend" directory
        
        $frontendPath = realpath(__DIR__ . '/');           // Get current frontend path

        // Convert URL to actual file path
        $relativePath = str_replace("http://127.0.0.1:8000/storage/", "storage/app/public/", $modelImageURL);
        $fullPath = $backendPath . "/" . $relativePath;
        echo "Backend Path: " . $backendPath;
        echo "Full Path: " . $fullPath;
        // Define target folder dynamically
        $targetDir = $frontendPath . "/image/tryon/";
        $targetFile = $targetDir . "input_image.jpg";

        // ✅ Ensure the target directory exists
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true); // Creates folder if it doesn't exist
        }

        if (file_exists($fullPath)) {
            if (copy($fullPath, $targetFile)) {
                $response = "Model image saved successfully!";
            } else {
                $response = "Failed to copy the image.";
            }
        } else {
            $response = "File not found: " . $fullPath;
        }


       
    }
}

echo $response;
?>
