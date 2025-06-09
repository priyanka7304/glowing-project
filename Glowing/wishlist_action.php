<?php
include 'conn.php';
session_start();

// Ensure session is started before accessing user_id
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'not_logged_in']);
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['pid'])) {
    $pid = $_POST['pid'];

    // Check if the product is already in the wishlist
    $query = "SELECT * FROM wishlist_tbl WHERE cid = '$user_id' AND pid = '$pid'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Remove from wishlist
        $delete_query = "DELETE FROM wishlist_tbl WHERE cid = '$user_id' AND pid = '$pid'";
        if (mysqli_query($conn, $delete_query)) {
            echo json_encode(['status' => 'unbookmarked', 'message' => 'Product removed from wishlist']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to remove product']);
        }
    } else {
        // Add to wishlist
        $insert_query = "INSERT INTO wishlist_tbl (pid, cid) VALUES ('$pid', '$user_id')";
        if (mysqli_query($conn, $insert_query)) {
            echo json_encode(['status' => 'bookmarked', 'message' => 'Product is added to wishlist']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add product']);
        }
    }
}
?>
