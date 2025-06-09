<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
session_start();
include 'conn.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(["success" => false, "error" => "User not logged in"]);
    exit();
}

$query = "SELECT * FROM customer_tbl WHERE cid = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $name = htmlspecialchars($row['name']);
    $email = htmlspecialchars($row['email']);
    $contact = htmlspecialchars($row['contact_no']);
    $storedPassword = $row['password'];
} else {
    echo json_encode(["success" => false, "error" => "User not found"]);
    exit();
}

$success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    
    if (empty($old_password) || empty($new_password)) {
        $error = "Both fields are required.";
    } elseif ($old_password !== $storedPassword) {
        $error = "Old password is incorrect.";
    } elseif (strlen($new_password) < 4) {
        $error = "New password must be at least 4 characters long.";
    } else {
        $updateQuery = "UPDATE customer_tbl SET password = ? WHERE cid = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("si", $new_password, $user_id);
        
        if ($updateStmt->execute()) {
            $success = true; // Indicating success for JavaScript
        } else {
            $error = "Error updating password. Try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password</title>
<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
  
<link rel="shortcut icon" href="favicon.svg" />
<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<style>
    .form-gap { padding-top: 120px; }
    .formTitle { font-weight: 600; margin-top: 20px; color: red; text-align: center; }
</style>
</head>
<body style="background-color: rgb(240 240 240)">
<div class="form-gap"></div>
<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <!-- Back Button -->
                        <a href="user.php"  style="position: absolute; left: 26px; top: 15px;">
                            <i class="fa fa-arrow-left" style="font-size:15px;color:black"></i>
                        </a>

                        <h3><i class="fa fa-lock fa-4x"></i></h3>
                        <h2 class="text-center">Change Password</h2>
                        <p>You can reset your password here.</p>
                        <?php if (!empty($error)) echo "<h6 class='formTitle'>$error</h6>"; ?>
                        <div class="panel-body">
                            <form id="register-form" role="form" autocomplete="off" class="form" method="post">
                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Old password" name="old_password" required><br>
                                    <input type="password" class="form-control" name="new_password" placeholder="New password" required>
                                </div>
                                <input name="btn" class="btn btn-lg btn-primary btn-block" value="Reset Password" type="submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert Script -->
<?php if ($success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Password Updated',
        text: 'Your password has been changed successfully.',
        showConfirmButton: false,
        timer: 2000
    }).then(() => {
        window.location.href = 'login.php';
    });
</script>
<?php endif; ?>

</body>
</html>
