<?php
if (isset($_GET['pincode'])) {
    $pincode = intval($_GET['pincode']); // Sanitize input

    // Load the JSON file containing PIN codes
    $json_file = "top_50_pincodes.json"; // Ensure the file path is correct
    if (!file_exists($json_file)) {
        echo json_encode(["status" => "error", "message" => "Pincode data not found"]);
        exit;
    }

    $json_data = file_get_contents($json_file);
    $pincodes = json_decode($json_data, true);

    // Extract only the pincode values from JSON
    $serviceable_pincodes = array_column($pincodes, "pincode");

    // Check if the entered pincode is available
    if (in_array($pincode, $serviceable_pincodes)) {
        echo json_encode(["status" => "available"]);
    } else {
        echo json_encode(["status" => "not_available"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
