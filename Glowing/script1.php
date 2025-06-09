<?php
$apiUrl = "http://127.0.0.1:5000/upload";
$filePath = 'image/tryon/input_image.jpg';
$uniqueName = uniqid('img_', true) . '.' . 'jpg';
$uploadDir = 'image/tryon';
$outputPath = $uploadDir . $uniqueName;

if (!file_exists($filePath)) {
    die("File does not exist: $filePath");
}

$cfile = curl_file_create($filePath, mime_content_type($filePath), basename($filePath));
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'CURL Error: ' . curl_error($ch);
    curl_close($ch);
    exit;
}

$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpStatus !== 200) {
    die("API returned HTTP status code $httpStatus");
}

if (!file_put_contents($outputPath, $response)) {
    echo "Failed to save the image.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Image Comparison</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/foundation.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/twentytwenty.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="container mt-4">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#imageModal">
            Open Image Comparison
        </button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Comparison</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="twentytwenty-container">
                        <img id="inputImage" src="images/<?php echo basename($filePath); ?>" alt="input" height="150px" width="350px" />
                        <img id="outputImage" src="images/<?php echo basename($outputPath); ?>" alt="output" height="150px" width="350px" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.event.move.js"></script>
    <script src="assets/js/jquery.twentytwenty.js"></script>
    <script>
        $(function(){
            $(".twentytwenty-container").twentytwenty();
        });
    </script>
</body>
</html>
