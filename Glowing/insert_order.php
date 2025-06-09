<?php
require 'vendor/autoload.php'; // Ensure you have installed the Razorpay PHP SDK

use Razorpay\Api\Api;

$keyId = "rzp_test_lP7c4T9H5YGiXt"; // Replace with your Razorpay Key ID
$keySecret = "FGjFH8q4GM1Ogr12F0IdYZfj"; // Replace with your Razorpay Key Secret

$api = new Api($keyId, $keySecret);

header("Content-Type: application/json");

// Get amount from request (ensure it's securely validated)
$amount = isset($_POST['amount']) ? intval($_POST['amount']) : 0;
$currency = "INR";

if ($amount <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid amount"]);
    exit;
}

try {
    $order = $api->order->create([
        'amount' => $amount, // Amount in paise (100 INR = 10000 paise)
        'currency' => $currency,
        'payment_capture' => 1 // Auto-capture payment
    ]);

    echo json_encode([
        "success" => true,
        "order_id" => $order['id'],
        "amount" => $order['amount'],
        "currency" => $order['currency']
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
