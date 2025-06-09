<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $today = date('Y-m-d');

    $check_spin_query = "SELECT * FROM user_spin_log WHERE user_id = ". $user_id;
    $check_spin_result = mysqli_query($conn, $check_spin_query);

    if (mysqli_num_rows($check_spin_result) > 0) {
        echo json_encode(array("canSpin" => false));
    } else {
        echo json_encode(array("canSpin" => true));
    }
}
?>
