<?php 
session_start();
include 'conn.php';

$mail = mysqli_real_escape_string($conn, $_SESSION['cust_mail']); // Securing email input
$qry = "SELECT * FROM customer_tbl WHERE email='$mail'"; // Fixed SQL query

$result = mysqli_query($conn, $qry);
if (mysqli_num_rows($result) > 0) {

    $otp = rand(100000, 999999);
    $_SESSION['otp_creation_time'] = time();
    $_SESSION['random_otp'] = $otp;

    require 'PHPMailer/PHPMailerAutoload.php';
    require 'PHPMailer/class.phpmailer.php';
    require 'PHPMailer/class.smtp.php';

    $data = mysqli_fetch_array($result);
    $_SESSION['user_name_data'] = $data['name'];

    $subject = "Forgot Password";
    $setfrom = "Glowing";
    $uid = $_SESSION['cust_mail']; // Make sure this is securely fetched

    $message = "
        <html>
        <head>
        <title>OTP for Password Recovery</title>
        </head>
        <body>
        <p>Dear {$_SESSION['user_name_data']},</p>
        <p>You have requested to recover your password. Use the OTP below:</p>
        <h3 style='text-align:center;'>{$_SESSION['random_otp']}</h3>
        <p>This OTP is valid for a single use.</p>
        <p>Thank you, <br> Glowing</p>
        </body>
        </html>
    ";

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPSecure = 'tls';
    $mail->SMTPAuth = true;
    $mail->CharSet = "UTF-8";
    $mail->Port = 587;
    $mail->Username = 'glowing1707@gmail.com';
    $mail->Password = 'mqpllcdntiojmwll'; // Replace with a secure method
    $mail->FromName = $setfrom;
    $mail->addAddress($uid);
    $mail->Subject = $subject;
    $mail->msgHTML($message);

    echo '<script>
        Swal.fire({
            title: "Processing...",
            text: "Sending OTP, please wait...",
            icon: "info",
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
    </script>';

   if ($mail->send()) {
    header("Location: verify_code.php");
    exit();
}

}
?>
