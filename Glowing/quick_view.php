<?php
header('Content-Type: application/json'); 
include 'conn.php';

$pid = isset($_POST['id']) ? intval($_POST['id']) : 0; // Changed from $_GET to $_POST

// Debugging - Log received PID
error_log("Received PID: " . $pid);  

if ($pid <= 0) {
    echo json_encode(["error" => "Invalid product ID"]);
    exit;
}

$query = "SELECT * FROM product_tbl WHERE pid = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(["error" => "SQL Prepare Failed", "details" => $conn->error]);
    exit;
}

$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $response = $result->fetch_assoc();
    // Decode extra images
    $response['extra_images'] = json_decode($response['extra_images']);
} else {
    $response = ["error" => "Product not found"];
}

$stmt->close();	
echo json_encode($response, JSON_UNESCAPED_SLASHES);
exit;
?>