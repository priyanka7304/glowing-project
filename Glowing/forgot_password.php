<!DOCTYPE html>
<?php
 session_start();
 include 'conn.php';
  
 ?>
<!-- beautify ignore:start -->
<html lang="en" class="light-style  customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

  
<!--  auth-forgot-password-basic       , Wed, 09 Feb 2022 09:14:39 GMT -->
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Glowing</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
    
    <meta name="description" content="Start your development with a Dashboard for Bootstrap 5" />
    <meta name="keywords" content="dashboard, bootstrap 5 dashboard, bootstrap 5 design, bootstrap 5">
    <!-- Canonical SEO -->
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
        }
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #007bff);
        }
    </style>
   
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'GA_MEASUREMENT_ID');
    </script>
    <!-- Custom notification for demo -->
    <!-- beautify ignore:end -->

</head>

<body>
 <?php
  if(isset($_POST['sbtn']))
 {  
    $qry="select * from customer_tbl where email='".$_POST['eid']."'";
    //echo $qry;die;
     $result=mysqli_query($conn,$qry);
     if(mysqli_num_rows($result)>0)
     {
        $_SESSION['cust_mail']=$_POST['eid'];
        $otp=rand(100000,999999);
        
        $_SESSION['otp_creation_time'] = time();

        
        require 'PHPMailer/PHPMailerAutoload.php';
        require 'PHPMailer/class.phpmailer.php';
       // require 'PHPMailer/class.smtp.php';
        $data=mysqli_fetch_array($result);
        $_SESSION['user_name_data']=$data['name'];
        $otp=rand(100000,999999);
        $_SESSION['random_otp']=$otp;
        //$to_id = $_POST['toid'];
        //$_SESSION['forgot_email']=$uid;
        $uid=$_POST['eid'];
        $subject = "Forgot Password";
        $setfrom="Glowing";
        
        // Retrieve the email template required
        $message = '
                    <html>
                    <head>
                    <title>HTML email</title>
                    <style>

                    </style>
                    </head>
                    <body>
                    
                    <div class="c-email" style="width:60%;margin:auto;border:1px solid #BAE3FF;border-radius:5px;padding:30px 30px 12px 30px;">
                
                      <div style="text-align:center">
                        Glowing
                      </div>
                      
                      <div class="c-email__content">
                        <p style="font-size:14px;font-family:roboto;color:#383838;font-weight:bold;">
                          Dear '.$_SESSION['user_name_data'].',</p>

                        <o>You have requested to recover your password for online access to our website. We have generated a One - Time Passcode for you which will verify that you have requested access. This One - Time Passcode is time sensitive and valid for a single use.</o><br>

                        <div class="c-email__code" style="text-align:center;margin-top:10px;margin-bottom:10px">
                          <span style="font-size:15px;font-family:roboto;color:#388080;font-weight:bold;">'.$_SESSION['random_otp'].'</span>
                        </div>
                      </div>
                     
                        <hr>
                        <div style="font-size:10px;font-family:roboto;color:#383838;text-align:center">
                            
                            <p>Thank you for using our services</p>
							<p>Glowing</p>
							<p>Contact: 7043725200</p>
							<p>Email: glowing1707@gmail.com</p>
                        </div>
                    </div>
                    </body>
                    </html>
            ';
            $mail = new PHPMailer();
        
            $mail->isSMTP();
            //$mail->SMTPDebug = 2;
            $mail->Host = 'smtp.gmail.com';
            $mail -> SMTPSecure = 'tls';
            $mail -> SMTPAuth = true;
            $mail->CharSet = "UTF-8";
            $mail->Port = 587;
            $mail->Username   = 'glowing1707@gmail.com';
            $mail->Password   = 'mqpllcdntiojmwll';
            $mail->FromName = $setfrom;
            $mail->addAddress($uid);
            $mail->Subject = $subject;
            $mail->msgHTML($message);  
			

        echo '<script>
            Swal.fire({
                title: "Processing...",
                text: "Please wait while we send the OTP.",
                icon: "info",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        </script>';

        if ($mail->send()) {
            echo '<script>
                setTimeout(function() {
                    Swal.fire({
                        title: "Success!",
                        text: "OTP sent successfully. Check your email.",
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "verify_code.php";
                    });
                }, 2000);
            </script>';
        } else {
            echo '<script>
                Swal.fire({
                    title: "Error!",
                    text: "Failed to send OTP. Please try again.",
                    icon: "error",
                });
            </script>';
        }
    } else {
        echo '<script>
            Swal.fire({
                title: "Email Not Found!",
                text: "The provided email is not registered.",
                icon: "error",
                timer: 2000,
                showConfirmButton: false
            });
        </script>';
    }
}
?>

<div class="container-xxl">
  
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h3 class="fw-bold"><a href="index.php"><img class="footer__logo--img" src="assets/img/logo.png" alt="logo-img" style="width: 45%;"></a></h3>
                <p class="text-muted">Forgot Password? 🔒</p>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="eid" placeholder="Enter your email" required>
                </div>
                <button type="submit" name="sbtn" class="btn btn-primary w-100">Send Otp</button>
            </form>
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">&#8592; Back to Login</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
		</div>
      </div>
      <!-- /Forgot Password -->
    </div>
  

<!-- / Content -->

  
 
  <!-- Core JS -->
  <!-- Main JS -->


  <!-- Page JS -->

</body>


<!--  auth-forgot-password-basic       , Wed, 09 Feb 2022 09:14:39 GMT -->
</html>
