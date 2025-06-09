<?php
session_start();
$response = ['upload_success' => isset($_SESSION['upload_success']) && $_SESSION['upload_success']];
unset($_SESSION['upload_success']); // Reset session after reading
header('Content-Type: application/json');
echo json_encode($response);
?>
