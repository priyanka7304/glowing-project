<?php
include 'conn.php';

if (isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];

    // Fetch shades for the product by joining color_tbl and color_details
    $shade_query = "
        SELECT c.color_id, c.color_details, cd.name, cd.hex_value, c.color_image
        FROM color_tbl c
        JOIN color_details cd ON c.color_details = cd.id
        WHERE c.pid = $productId AND c.qty > 0
    ";
    $shade_result = mysqli_query($conn, $shade_query);

    $shades = [];
    while ($row = mysqli_fetch_assoc($shade_result)) {
        $row['color_image'] = $laravelBaseUrl . $row['color_image']; // Prepend base URL to image path
        $shades[] = $row;
    }

    echo json_encode($shades);
} else {
    echo json_encode([]); // Return empty array if no product_id is provided
}
?>
