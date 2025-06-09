<?php
header('Content-Type: application/json'); // Ensure JSON response
$apiUrl = "http://127.0.0.1:5000/upload/" . $_POST['category'].'/'.$_POST['color'];
//echo $apiUrl;
$filePath = 'image/tryon/input_image.jpg';
$uniqueName = uniqid('img_', true) . '.jpg';
$uploadDir = 'image/tryon/';
$outputPath = $uploadDir . $uniqueName;

// Check if file exists
if (!file_exists($filePath)) {
    echo json_encode(["error" => "File does not exist: $filePath"]);
    exit;
}

// Prepare the CURL file upload
$cfile = curl_file_create($filePath, mime_content_type($filePath), basename($filePath));
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute CURL and capture response
$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(["error" => "CURL Error: " . curl_error($ch)]);
    curl_close($ch);
    exit;
}

// Check HTTP status code
$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpStatus !== 200) {
    echo json_encode(["error" => "API returned HTTP status code $httpStatus"]);
    exit;
}

// Save the response image
if (file_put_contents($outputPath, $response)) {
    echo json_encode(["success" => true, "outputImage" => $outputPath]);
} else {
    echo json_encode(["error" => "Failed to save the image."]);
}
?>
