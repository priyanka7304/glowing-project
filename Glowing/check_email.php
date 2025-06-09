<?php
include 'conn.php';

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $query = "SELECT * FROM customer_tbl WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "exists";
    } else {
        echo "available";
    }
}
?>
