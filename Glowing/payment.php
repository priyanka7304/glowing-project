<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    
    if (!isset($_POST['address_id']) || empty($_POST['address_id'])) {
        $_SESSION['error'] = "Please select an address before proceeding to payment.";
        header("Location: checkout.php");
        exit();
    }

    // Proceed with payment process
}

?>