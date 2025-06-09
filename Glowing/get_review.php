<?php
include 'conn.php';
session_start();

header('Content-Type: application/json');

if (isset($_GET['review_id'])) {
    $review_id = intval($_GET['review_id']);
    $cid = $_SESSION['user_id'] ?? null;

    if (!$cid) {
        echo json_encode(["status" => "error", "message" => "You must be logged in to perform this action."]);
        exit;
    }

    $query = "SELECT rating, review FROM rating_tbl WHERE rid = '$review_id' AND cid = '$cid'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(["status" => "success", "rating" => $row['rating'], "review" => $row['review']]);
    } else {
        echo json_encode(["status" => "error", "message" => "Review not found."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
