<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<title>Glowing</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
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
        .form-control {
            font-family: 'IBM Plex Sans', sans-serif;
        }
    </style>
</head>
<body><?php
session_start();
require_once("conn.php");

if (isset($_POST['sbtn'])) {
    $code = $_POST['a'] . $_POST['b'] . $_POST['c'] . $_POST['d'] . $_POST['e'] . $_POST['f'];

    if ($_SESSION['random_otp'] == $code) {
        if (time() - $_SESSION['otp_creation_time'] < 100) {
            header("Location: set_password.php");
            exit();
        } else {
            echo '<script>Swal.fire({
                title: "Oops!",
                text: "Session/OTP has expired",
                icon: "error",
                timer: 2000,
                showConfirmButton: false
            });</script>';
        }
    } else {
        echo '<script>Swal.fire({
                title: "Oops!",
                text: "Invalid OTP",
                icon: "error",
                timer: 2000,
                showConfirmButton: false
            });</script>';
    }
}

// Ensure the OTP creation time is set
if (!isset($_SESSION['otp_creation_time'])) {
    $_SESSION['otp_creation_time'] = time();
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Glowing</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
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
        .form-control {
            font-family: 'IBM Plex Sans', sans-serif;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h3 class="fw-bold"><a href="index.php"><img class="footer__logo--img" src="assets/img/logo.png" alt="logo-img" style="width: 45%;"></a></h3><br>
                <p class="text-muted">Enter Verification Code 🔒</p>
            </div>

            <p class="text-muted mb-4">We sent a verification code to your mail. Enter the code from the email below.
                <span class="fw-bold d-block mt-2"> <?php echo $_SESSION['cust_mail'] ?> </span>
            </p>

            <form method="POST" class="mb-2">
                <div class="mb-3 d-flex justify-content-center">
                    <?php for ($i = 1; $i <= 6; $i++) { ?>
                        <input type="text" class="form-control text-center mx-1 otp-input" maxlength="1" name="<?php echo chr(96 + $i); ?>" required>
                    <?php } ?>
                </div>
                <button type="submit" name="sbtn" class="btn btn-primary w-100 mb-3">Verify my account</button>
            </form>

            <div class="text-center">Didn't get the code? <a href="resend_otp.php">Resend</a></div>
            <center><div class="timer"><time id="countdown"></time></div></center>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var totalTime = 120; // Total countdown time (120 seconds)
            var startTime = <?php echo $_SESSION['otp_creation_time']; ?>; // Fetch session time
            var currentTime = Math.floor(Date.now() / 1000); // Get current timestamp
            var elapsedTime = currentTime - startTime;

            var remainingTime = totalTime - elapsedTime;
            if (remainingTime < 0) remainingTime = 0; // Prevent negative values

            function startCountdown() {
                function updateTimer() {
                    var minutes = Math.floor(remainingTime / 60);
                    var seconds = remainingTime % 60;
                    if (seconds < 10) seconds = "0" + seconds;

                    document.getElementById("countdown").innerHTML = minutes + ":" + seconds;

                    if (remainingTime > 0) {
                        remainingTime--;
                        setTimeout(updateTimer, 1000);
                    } else {
                        document.getElementById("countdown").innerHTML = "Expired";
                    }
                }
                updateTimer();
            }

            startCountdown();
        });

        // JavaScript to move focus to the next input or previous input when typing or deleting
        const otpInputs = document.querySelectorAll('.otp-input');

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                // Move to the next input when a digit is entered
                if (input.value.length == 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }

                // Move to the previous input when the value is deleted (backspace)
                if (input.value.length == 0 && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            input.addEventListener('keydown', (event) => {
                // Allow backspace to move to the previous input
                if (event.key === 'Backspace' && input.value.length === 0 && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
