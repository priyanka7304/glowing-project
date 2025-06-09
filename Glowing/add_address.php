<?php
session_start(); // Start the session
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not logged in']);
        exit();
    }

    $caid = intval($_POST['caid']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $building_name = mysqli_real_escape_string($conn, $_POST['building_name']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $cid = $_SESSION['user_id'];

    if ($caid > 0) {
        // Update existing address
        $query = "UPDATE customer_address_tbl SET first_name=?, last_name=?, phone_no=?, pincode=?, city=?, state=?, building_name=?, area=? WHERE caid=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssi", $first_name, $last_name, $phone_no, $pincode, $city, $state, $building_name, $area, $caid);
    } else {
        // Insert new address
        $query = "INSERT INTO customer_address_tbl (cid, first_name, last_name, phone_no, pincode, city, state, building_name, area) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issssssss", $cid, $first_name, $last_name, $phone_no, $pincode, $city, $state, $building_name, $area);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
}

?>
