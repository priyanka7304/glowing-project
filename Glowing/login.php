<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- ===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
	<script src="https://apis.google.com/js/platform.js" async defer></script>

    <!-- jQuery and jQuery Validation -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ===== CSS ===== -->
    <link rel="stylesheet" href="style.css" />
    <title>Glowing</title>
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">

		<style>
				.form .input-field {
					position: relative;
					height: 41px;
					width: 100%;
					margin-top: 24px;
				}

		</style>
  </head>
  <?php
	include 'conn.php';
	if(isset($_POST['btn_submit']))
	{
		//register
		$str="insert into customer_tbl(cid,name,email,contact_no,password,status,registration_date) values(NULL,'".$_POST['cname']."','".$_POST['email']."','".$_POST['contact_no']."','".$_POST['password']."','active',now());";
		mysqli_query($conn,$str);
	}
	$msg="";
	if(isset($_POST['btn']))
	{
		//login
		$str="select * from customer_tbl where email='".$_POST['email']."' and password='".$_POST['password']."'";
		$a=mysqli_query($conn,$str);
		$data=mysqli_fetch_array($a);
		$count=mysqli_num_rows($a);

		if($count > 0)
		{
			if($data['status'] === 'blocked') {
				$msg = "Your account is blocked. You cannot log in.";
			} else {
				session_start();
				$_SESSION['user_id']=$data['cid'];
				$_SESSION['user_name']=$data['name'];
				if(isset($_POST['rem']))
				{
					setcookie("email",$_POST['email'],time()+(86400*60));
					setcookie("password",$_POST['password'],time()+(86400*60));
				}
				else
				{
					setcookie("email","");
					setcookie("password","");
				}
				header('location:index.php');
			}
		}
		else
		{
			$msg="Invalid username and password*";
		}
	}
?>
  <body>
    <div class="container">
      <div class="forms">
        <div class="form login">
          <span class="title">Login</span>

          <form method="POST">

            <div class="input-field">
              <input type="email" placeholder="Enter your email" name="email" value="<?php if(isset($_COOKIE['email'])){ echo $_COOKIE['email']; } ?>"  autocomplete="off" required />
              <i class="uil uil-envelope icon"></i>
            </div>

            <div class="input-field">
              <input type="password" class="password" name="password" placeholder="Enter your password" value="<?php if(isset($_COOKIE['password'])){ echo $_COOKIE['password']; } ?>" autocomplete="off" required />
              <i class="uil uil-lock icon"></i>
              <i class="uil uil-eye-slash showHidePw"></i>
            </div>

            <div class="checkbox-text">
              <div class="checkbox-content">
                <input type="checkbox" id="logCheck" name="rem" <?php if(isset($_COOKIE['email'])){ ?> checked <?php }?> />
                <label for="logCheck" class="text">Remember me</label>
              </div>

              <a href="forgot_password.php" class="text">Forgot password?</a>
            </div>

            <div class="input-field button">
              <input type="submit"  name="btn" value="Login" />
            </div>
          </form>
		  <br>
			<p style="color:red"><?php echo $msg ?></p>
          <div class="login-signup">
            <span class="text"
              >Not a member?
              <a href="#" class="text signup-link">Signup Now</a>
            </span>
          </div>
        </div>

        <!-- Registration Form -->
        <div class="form signup">

          <span class="title">Registration</span>

          <form method="POST">

            <div class="input-field">
              <input type="text" placeholder="Enter your name" name="cname" id="usernames" autocomplete="off" required />
              <i class="uil uil-user"></i>
            </div>
			<span style="color : red;font-size:12px;font-weight: 525;" id="usercheck"></span>

			<div class="input-field">
              <input type="email" placeholder="Enter your email" name="email" id="email" autocomplete="off" required />
              <i class="uil uil-envelope icon"></i>
            </div>
			<span style="color : red;font-size:12px;font-weight: 525;" id="emailvalid" ></span>

			<div class="input-field">
              <input type="text" placeholder="Enter your contact" name="contact_no" id="phone" autocomplete="off" required />
              <i class="uil uil-phone icon"></i>
            </div>
			<span style="color : red;font-size:12px;font-weight: 525;" id="phonecheck" ></span>

            <div class="input-field">
              <input type="password" class="password" placeholder="Create a password" name="password" id="password" autocomplete="off" required />
              <i class="uil uil-lock icon"></i>
            </div>
			<span style="color : red;font-size:12px;font-weight: 525;" id="passcheck" ></span>

            <div class="input-field">
              <input type="password" class="password" placeholder="Confirm a password" id="conpassword" autocomplete="off" required />
              <i class="uil uil-lock icon"></i>
              <i class="uil uil-eye-slash showHidePw"></i>
            </div>
			<span style="color : red;font-size:12px;font-weight: 525;" id="conpasscheck"></span>

            <div class="checkbox-text">
              <div class="checkbox-content">
                <input type="checkbox" id="termCon" required /> 
                 <label for="termCon" class="text">I accepted all <a href="term.php">terms and conditions</a></label>
              </div>
            </div>

            <div class="input-field button" style="margin-top:2%;">
              <input type="submit" name="btn_submit" id="r" value="Signup" />
            </div>

           <div class="login-signup" style="margin-top: 9px;">
				<span class="text">Already a member?
				  <a href="#" class="text login-link">Login Now</a>
				</span>
			</div>
		  </form>

        </div>
      </div>
    </div>
	<img src="./assets/img/5.gif" width="450" height="420">
    <script src="script.js"></script>
	<script>

$(document).ready(function(){
    $("#usercheck").hide();
    var usernameError = true;
    $("#usernames").keyup(function () {
        validateUsername();
    });

    function validateUsername() {
        var usernameValue = $("#usernames").val();
        if (usernameValue == "") {
            $("#usercheck").show();
            $("#usercheck").text("*UserName is missing");
            usernameError = false;
            return false;
        } else if (usernameValue.length < 3 || usernameValue.length > 10) {
            $("#usercheck").show();
            $("#usercheck").text("*username must be between 3 to 10 character");
            usernameError = false;
            return false;
        } else {
            $("#usercheck").hide();
            usernameError = true;
        }
    }

    $("#phonecheck").hide();
    let phoneError = true;
    $("#phone").keyup(function () {
        validatePhone();
    });
    function validatePhone() {
        let phoneValue = $("#phone").val();
        if (phoneValue == "") {
            $("#phonecheck").show();
            $("#phonecheck").html("*Contact number is missing");
            phoneError = false;
            return false;
        } else {
            $("#phonecheck").hide();
            phoneError = true;
        }
    }

    $("#passcheck").hide();
    let passwordError = true;
    $("#password").keyup(function () {
        validatePassword();
    });
    function validatePassword() {
        let passwordValue = $("#password").val();
        if (passwordValue == "") {
            $("#passcheck").show();
            $("#passcheck").html("*Password is missing");
            passwordError = false;
            return false;
        }
        if (passwordValue.length < 4 || passwordValue.length > 6) {
            $("#passcheck").show();
            $("#passcheck").html("*password must be between 4 and 6 digit");
            passwordError = false;
            return false;
        } else {
            $("#passcheck").hide();
            passwordError = true;
        }
    }

    $("#conpasscheck").hide();
    let confirmPasswordError = true;
    $("#conpassword").keyup(function () {
        validateConfirmPassword();
    });
    function validateConfirmPassword() {
        let confirmPasswordValue = $("#conpassword").val();
        let passwordValue = $("#password").val();

        if (confirmPasswordValue == "") {
            $("#conpasscheck").show();
            $("#conpasscheck").html("*Confirm Password is missing");
            passwordError = false;
            return false;
        } else if (passwordValue !== confirmPasswordValue) {
            $("#conpasscheck").show();
            $("#conpasscheck").html("*Password didn't Match");
            confirmPasswordError = false;
            return false;
        } else {
            $("#conpasscheck").hide();
            confirmPasswordError = true;
        }
    }

    $("#emailvalid").hide();
    var emailError = true;
    $("#email").keyup(function () {
        validateEmail();
    });
    function validateEmail() {
        var emailValue = $("#email").val();
        if (emailValue == "") {
            $("#emailvalid").show();
            $("#emailvalid").text("*Email is missing");
            emailError = false;
            return false;
        } else {
            $.ajax({
                url: 'check_email.php',
                method: 'POST',
                data: {email: emailValue},
                success: function(response) {
                    if (response.trim() == "exists") {
                        $("#emailvalid").show();
                        $("#emailvalid").text("*Email is already registered");
                        emailError = false;
                    } else {
                        $("#emailvalid").hide();
                        emailError = true;
                    }
                },
                error: function() {
                    alert("Error checking email availability.");
                }
            });
        }
    }

    $("#r").click(function (event) {
        event.preventDefault(); // Prevent form submission
        validateUsername();
        validatePassword();
        validateConfirmPassword();
        validateEmail();
        validatePhone();

        if (usernameError && passwordError && confirmPasswordError && emailError && phoneError) {
            $("#r").closest('form').submit(); // Submit the form if validation passes
        }
    });
});

		</script>
  </body>
</html>
