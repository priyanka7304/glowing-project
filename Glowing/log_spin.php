<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $discount_code = $_POST['discount_code'];
    $offer_id = intval($_POST['offer_id']);
    $current_time = date('Y-m-d H:i:s');

    $insert_query = "INSERT INTO user_spin_log (user_id, discount_code, offer_id, last_spin_time) VALUES ($user_id, '$discount_code', $offer_id, '$current_time')
                    ON DUPLICATE KEY UPDATE discount_code = '$discount_code', offer_id = $offer_id, last_spin_time = '$current_time'";

    if (mysqli_query($conn, $insert_query)) {
        echo json_encode(array("status" => "success"));
    } else {
        echo json_encode(array("status" => "error", "message" => mysqli_error($conn)));
    }
}
?>
