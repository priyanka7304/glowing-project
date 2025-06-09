<?php
session_start();
require_once("conn.php");
?>
<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Glowing</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- jQuery and jQuery Validation -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .form-control.is-invalid {
            color: #000; /* Set text color to black */
            border-color: #ced4da; /* Keep border color normal */
        }
        .error {
            color: red;
            font-size: 0.875rem;
            margin-top: 5px;
        }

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
        .text-center h3 {
            font-size: 1.75rem;
            font-weight: bold;
        }
        .footer__logo--img {
            width: 45%;
        }
    </style>

    <script>
        $(document).ready(function () {
            $("form").validate({
                rules: {
                    pwd: {
                        required: true,
                        minlength: 4
                    },
                    cpwd: {
                        required: true,
                        equalTo: "#password"
                    }
                },
                messages: {
                    pwd: {
                        required: "Please enter a password.",
                        minlength: "Your password must be at least 4 characters long."
                    },
                    cpwd: {
                        required: "Please confirm your password.",
                        equalTo: "Password and Confirm Password must match."
                    }
                },
                submitHandler: function (form) {
                    form.submit();
                }
            });
        });
    </script>
</head>
<body>

<?php
if (isset($_POST['sbtn'])) {
    if ($_POST['pwd'] == $_POST['cpwd']) {
        $mail = $_SESSION['cust_mail'];
        $str = "UPDATE customer_tbl SET password = '" . $_POST['cpwd'] . "' WHERE email = '" . $mail . "'";
        mysqli_query($conn, $str);
        
        echo '<script>
                Swal.fire({
                    title: "Success!",
                    text: "Password is successfully updated",
                    icon: "success",
                    timer: 1000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "login.php"; // Redirect to login page
                });
              </script>';
        
    } else {
        echo '<script>
                Swal.fire({
                    title: "Oops!",
                    text: "Password did not match",
                    icon: "error",
                    timer: 1000,
                    showConfirmButton: false
                });
              </script>';
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold"><a href="index.php"><img class="footer__logo--img" src="assets/img/logo.png" alt="logo-img"></a></h3>
            <p class="text-muted">Reset Password 🔒</p>
        </div>

        <form method="POST" class="mb-3">
            <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password">New Password</label>
                <input type="password" id="password" class="form-control" name="pwd" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
            </div>
            <div class="mb-3 form-password-toggle">
                <label class="form-label" for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" class="form-control" name="cpwd" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
            </div>

            <button type="submit" name="sbtn" class="btn btn-primary w-100 mb-3">Set New Password</button>
        </form>

        <div class="text-center">
            <a href="login.php" class="text-decoration-none">
                &#8592;  Back to login
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
