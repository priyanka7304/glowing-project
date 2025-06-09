<?php 
include 'conn.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pid = isset($_POST['pid']) ? intval($_POST['pid']) : 0;
    $cid = $_SESSION['user_id'] ?? null;
    $action = $_POST['action'] ?? '';

    if (!$cid) {
        echo json_encode(["status" => "error", "message" => "You must be logged in to perform this action."]);
        exit;
    }

    if ($action == 'delete') {
        $review_id = intval($_POST['review_id']);
        $delete_query = "DELETE FROM rating_tbl WHERE rid = '$review_id' AND cid = '$cid'";
        if (mysqli_query($conn, $delete_query)) {
            echo json_encode(["status" => "success", "message" => "Review deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error deleting review."]);
        }
        exit;
    }

    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $review = isset($_POST['review']) ? mysqli_real_escape_string($conn, $_POST['review']) : '';

    if (empty($rating) || empty($review)) {
        echo json_encode(["status" => "error", "message" => "Rating and review cannot be empty."]);
        exit;
    }

    if ($action == 'update' && isset($_POST['review_id'])) {
        $review_id = intval($_POST['review_id']);

        $check_review = mysqli_query($conn, "SELECT rid FROM rating_tbl WHERE rid = '$review_id' AND cid = '$cid'");
        if (mysqli_num_rows($check_review) > 0) {
            $update_query = "UPDATE rating_tbl SET rating = '$rating', review = '$review' WHERE rid = '$review_id' AND cid = '$cid'";
            if (mysqli_query($conn, $update_query)) {
                echo json_encode(["status" => "success", "message" => "Review updated successfully."]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error updating review."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Review not found."]);
        }
        exit;
    }

    // Insert new review
    $query = "INSERT INTO rating_tbl (pid, cid, rating, review, created_at) VALUES ('$pid', '$cid', '$rating', '$review', NOW())";
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Review submitted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error submitting review."]);
    }
}
?>
