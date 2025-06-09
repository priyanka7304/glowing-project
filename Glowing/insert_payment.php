<?php
include 'conn.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once 'vendor/tecnickcom/tcpdf/tcpdf.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["user_id"])) {
        echo json_encode(["success" => false, "message" => "User not logged in"]);
        exit;
    }

    $user_id = $_SESSION["user_id"];
    $address_id = $_POST["address_id"];
    $amount=$_POST["amount"]/100;
    $discount=$_POST["discount"]/100;
    // Fetch cart items with product prices
    $cart_query = "SELECT cart_tbl.*, product_tbl.price 
                   FROM cart_tbl 
                   JOIN product_tbl ON cart_tbl.pid = product_tbl.pid 
                   WHERE cart_tbl.cid = ?";
    $stmt = $conn->prepare($cart_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_data = $stmt->get_result();

    if ($cart_data->num_rows == 0) {
        echo json_encode(["success" => false, "message" => "Cart is empty"]);
        exit;
    }

    // Calculate grand total
    // $grand_total = 0;
    // while ($row = $cart_data->fetch_assoc()) {
    //     $grand_total += $row["price"] * $row["qty"];
    // }

    // Insert order into `order_tbl`
    $insert_order = "INSERT INTO order_tbl (caid, order_date_time,discount, grand_total, order_status) 
                     VALUES (?, NOW(), ?,?, 'pending')";
    $stmt = $conn->prepare($insert_order);
    $stmt->bind_param("idd", $address_id,$discount, $amount);
    if (!$stmt->execute()) {
        echo json_encode(["success" => false, "message" => "Order creation failed"]);
        exit;
    }

    $order_id = $stmt->insert_id; // Get the inserted order ID

    // Insert order details into `order_details`
    while ($row = $cart_data->fetch_assoc()) {
        $pid = $row["pid"];
        $cid = $row["shade_id"];
        $qty = $row["qty"];
        $subtotal = (float) $row["price"] * $qty;
    if(empty($cid))
    {
        $cid='NULL';
    }
        $query = "INSERT INTO order_details (order_id, pid, cid, qty, subtotal) 
                  VALUES ($order_id, $pid, $cid, $qty, $subtotal)";
                //   echo $query;
                  mysqli_query($conn,$query);
    }
    
    // Clear cart after order placement
    $conn->query("DELETE FROM cart_tbl WHERE cid = $user_id");
    
    // Razorpay Payment Details
    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $razorpay_order_id = $_POST['razorpay_order_id'];
    $razorpay_signature = $_POST['razorpay_signature'];

    // Verify Razorpay Payment
    $api_key = "FGjFH8q4GM1Ogr12F0IdYZfj";
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $razorpay_payment_id, $api_key);

    if ($generated_signature !== $razorpay_signature) {
        echo json_encode(["success" => false, "message" => "Invalid payment signature"]);
        exit;
    }
    $check_spin_query = "update user_spin_log set status='1' WHERE user_id = ". $user_id;
    $check_spin_result = mysqli_query($conn, $check_spin_query);
    // Insert payment record
    $insert_payment = "INSERT INTO payment_tbl (order_id, user_type, user_id, amount, payment_method, transaction_id, payment_status) 
                       VALUES (?, 'Customer', ?, ?, 'Online', ?, 'Completed')";
    $stmt = $conn->prepare($insert_payment);
    $stmt->bind_param("iids", $order_id, $user_id, $amount, $razorpay_payment_id);
    if (!$stmt->execute()) {
        echo json_encode(["success" => false, "message" => "Payment insertion failed"]);
        exit;
    }

    // Get user email
    $query = "SELECT email FROM customer_tbl WHERE cid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_email = $result->fetch_assoc()['email'];

    // Send Email Confirmation
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'glowing1707@gmail.com';
        $mail->Password = 'mqpllcdntiojmwll';  // Use environment variable instead!
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('glowing1707@gmail.com', 'Glowing');
        $mail->addAddress($user_email);
        $mail->Subject = 'Payment Confirmation';
        $mail->Body = "Dear Customer,\n\nWe are pleased to inform you that your order (Order ID: #$order_id) has been successfully placed, and your payment of ₹$amount has been received.\n\nYour order is now being processed, and we will notify you once it is shipped.\n\nThank you for shopping with us!\n\nBest regards,\nGLOWING Team";

        if ($mail->send()) {
            echo json_encode(["success" => true, "order_id" => $order_id, "message" => "Payment successful, email sent"]);
        } else {
            echo json_encode(["success" => true, "order_id" => $order_id, "message" => "Payment successful, but email failed"]);
        }
    } catch (Exception $e) {
        echo json_encode(["success" => true, "order_id" => $order_id, "message" => "Payment successful, but email error: " . $mail->ErrorInfo]);
    }
}
?>

