<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $coupon_code = $_POST['coupon_code'];

    // Check if the coupon code is valid for the user
    $check_coupon_query = "SELECT sw.label FROM user_spin_log usl JOIN spin_wheel_offers sw ON usl.offer_id = sw.id WHERE usl.user_id = ? AND usl.discount_code = ? and usl.status='0' ";
    $stmt = mysqli_prepare($conn, $check_coupon_query);
    mysqli_stmt_bind_param($stmt, "is", $user_id, $coupon_code);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $label = $row['label'];
        
        // Check for percentage discount (e.g., "5% OFF")
        if (preg_match('/(\d+)%/', $label, $matches)) {
            $discount_percentage = (float)$matches[1];
            echo json_encode(array("valid" => true, "discount_type" => "percentage", "discount_value" => $discount_percentage));
        } 
        // Check for fixed amount discount (e.g., "100₹ OFF")
        elseif (preg_match('/(\d+)₹/', $label, $matches)) {
            $discount_amount = (float)$matches[1];
            echo json_encode(array("valid" => true, "discount_type" => "fixed", "discount_value" => $discount_amount));
        } 
        // No valid discount pattern found
        else {
            echo json_encode(array("valid" => false));
        }
    } else {
        echo json_encode(array("valid" => false));
    }
}
?>