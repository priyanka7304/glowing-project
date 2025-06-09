<?php
// Database connection
include "../conn.php";
require '../PHPMailer/PHPMailerAutoload.php';
require '../PHPMailer/class.phpmailer.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch brands whose package will expire in 7 days
$sql = "
SELECT 
    b.brand_id,
    b.bname,
    b.email,
    p.amount,
    p.payment_date,
    DATE_ADD(p.payment_date, INTERVAL 1 YEAR) AS expiry_date
FROM payment_tbl p
JOIN brand_tbl b ON p.user_id = b.brand_id
WHERE p.user_type = 'Brand'
  AND DATE_ADD(p.payment_date, INTERVAL 1 YEAR)
      BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)
  AND p.payment_status = 'Completed'";

// Use mysqli_query() instead of $conn->query()
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $brandName = $row['bname'];
        $email = $row['email'];
        $expiryDate = $row['expiry_date'];
        $amount = $row['amount'];

        // Email details
        $subject = "Reminder: Your Subscription is Expiring Soon";
        $message = "
        <html>
        <head>
            <title>Subscription Expiry Reminder</title>
        </head>
        <body>
            <h2>Dear $brandName,</h2>
            <p>Your subscription package will expire on <b>$expiryDate</b>.</p>
            <p>Amount Paid: <b>₹$amount</b></p>
            <p>Please renew your subscription to avoid service interruption.</p>
            <br>
            <p>Thank you,</p>
            <p><b>Glowing Team</b></p>
        </body>
        </html>";

        // PHPMailer setup
        $mail = new PHPMailer();
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'glowing1707@gmail.com';    // Your email
            $mail->Password = 'mqpllcdntiojmwll';         // Your App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('glowing1707@gmail.com', 'Glowing');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            if ($mail->send()) {
                echo "Email sent to $email<br>";
            } else {
                echo "Failed to send email to $email: " . $mail->ErrorInfo . "<br>";
            }
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
} else {
    echo "No expiring subscriptions found.";
}

// Close the connection
mysqli_close($conn);
?>
