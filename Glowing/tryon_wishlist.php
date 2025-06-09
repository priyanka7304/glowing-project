
<?php
// session_start();
// include "conn.php"; // Ensure this file contains your DB connection
// if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['unset_session'])) {
//     unset($_SESSION['product_selected']);
//     exit;
// }

// if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id']) && !empty($_POST['product_id'])) {
//     $product_id = intval($_POST['product_id']);
//     $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

//     if (!$user_id) {
//         echo "redirect:login.php";
//         exit;
        
//     }

//     // Check if product already exists in wishlist
//     $check_query = "SELECT * FROM wishlist_tbl WHERE pid = $product_id AND cid = $user_id";
//     $check_result = mysqli_query($conn, $check_query);
//     if (mysqli_num_rows($check_result) > 0) {
//         echo "Product already added!";
//     } else {
//         // Insert only if the product is not already in the wishlist
//         $query = "INSERT INTO wishlist_tbl VALUES (NULL, $product_id, $user_id)";
//         $data = mysqli_query($conn, $query);

//         if ($data) {
//             echo "Added to wishlist successfully!";
//         } else {
//             echo "Failed to add to wishlist!";
//         }
//     }
// }
// else
// {
//     echo "no product selected";
// }
?>
<?php
session_start();
include "conn.php"; // Ensure this file contains your DB connection
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    //$product_id = $_SESSION['product_selected'];
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if (!$user_id) {
        echo "redirect:login.php";
        exit;
    }

    // Check if product exists in wishlist
    $check_query = "SELECT * FROM wishlist_tbl WHERE pid = $product_id AND cid = $user_id";
    $check_result = mysqli_query($conn, $check_query);

    if (!$check_result) {
        echo "error:" . mysqli_error($conn); // Return actual SQL error
        exit;
    }

    if (mysqli_num_rows($check_result) > 0) {
        // Remove from wishlist
        $delete_query = "DELETE FROM wishlist_tbl WHERE pid = $product_id AND cid = $user_id";
        if (mysqli_query($conn, $delete_query)) {
            echo "removed";
        } else {
            echo "error:" . mysqli_error($conn);
        }
    } else {
        // Add to wishlist
        $insert_query = "INSERT INTO wishlist_tbl (pid, cid) VALUES ($product_id, $user_id)";
        //echo $insert_query;
        if (mysqli_query($conn, $insert_query)) {
            echo "added";
        } else {
            echo "error:" . mysqli_error($conn);
        }
    }
} else {
    echo "error:Invalid request!";
}
?>
