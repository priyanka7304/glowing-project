<?php
session_start();
include 'conn.php';
if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    $_SESSION['product_selected']=$pid;
    $query = "SELECT color_details.hex_value ,color_details.rgb_value ,color_tbl.color_image
    FROM color_tbl 
    JOIN color_details ON color_tbl.color_details = color_details.id 
    WHERE color_tbl.pid = $pid";
    $result = mysqli_query($conn, $query);
    $colors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $colors[] = [
            "hex_value" => $row["hex_value"],
            "rgb_value" => $row["rgb_value"],
            "color_image" => $row["color_image"]
        ];
    }

    echo json_encode(["colors" => $colors]);
}
?>
