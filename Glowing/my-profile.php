<?php
session_start();
include 'conn.php';

$uid = $_SESSION['user_id'];
$query = "SELECT * FROM customer_tbl WHERE cid = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "<p>User not found.</p>";
    exit();
}

$name = htmlspecialchars($row['name']);
$email = htmlspecialchars($row['email']);
$contact = htmlspecialchars($row['contact_no']);
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Profile Form -->
<div id="my-profile-content" class="page-content">
  <form id="profile-form" class="profile-form">
    <div class="form-group">
      <label for="fullName">Full Name</label>
      <input type="text" id="fullName" name="name" value="<?php echo $name; ?>" />
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" />
      </div>
      <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="<?php echo $contact; ?>" />
      </div>
    </div>

    <div id="toggle-password" style="cursor: pointer; color: blue; margin-top: 10px;">
      <a href="reset.php">Do you want to change password?</a>
    </div>

    <div id="password-fields" class="hidden">
      <div class="form-row">
        <div class="form-group">
          <label for="old_password">Old Password</label>
          <input type="password" id="old_password" name="old_password" />
        </div>
        <div class="form-group">
          <label for="new_password">New Password</label>
          <input type="password" id="new_password" name="new_password" />
        </div>
      </div>
    </div>

    <button type="submit" class="submit-button">Update Profile</button>
    <div id="error-container" style="color: red; margin-top: 10px;"></div>
  </form>
</div>
<style>
.hidden {
  display: none;
}
.submit-button {
  width: 100%;
  padding: 12px;
  background-color: black;
  color: white;
  border: none;
  border-radius: 4px;
  font-weight: 500;
  margin-top: 20px;
  transition: background-color 0.2s;
}
.submit-button:hover {
  background-color: #333;
}
</style>
