<?php

include 'conn.php';
include 'header.php';




$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo '<script>window.location.href="login.php"</script>';
    echo json_encode(["success" => false, "error" => "User not logged in"]);
    exit();
}

// **Remove Item from Wishlist**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pid'])) {
    $pid = (int) $_POST['pid']; // Cast to integer to prevent SQL injection
    $query = "DELETE FROM wishlist_tbl WHERE pid = $pid AND cid = $user_id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "unbookmarked"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit();
}


$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["success" => false, "error" => "User not logged in"]);
    exit();
}

// **Fetch User Details**
$query = "SELECT * FROM customer_tbl WHERE cid = $user_id";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    $name = htmlspecialchars($row['name']);
    $email = htmlspecialchars($row['email']);
    $contact = htmlspecialchars($row['contact_no']);
    $storedPassword = $row['password'];
} else {
    echo json_encode(["success" => false, "error" => "User not found"]);
    exit();
}

// **Update User Profile**
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name']);
    $newEmail = trim($_POST['email']);
    $newContact = trim($_POST['phone']);

    try {
        
            $query = "UPDATE customer_tbl SET name='$newName', email='$newEmail', contact_no='$newContact' WHERE cid=$user_id";
        

        if (mysqli_query($conn, $query)) {
            echo json_encode(["success" => true, "message" => "Profile updated successfully!"]);
        } else {
            throw new Exception("Error updating profile.");
        }
    } catch (Exception $e) {
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
    exit();
}
?>
<div class="dashboard-layout container" style="margin-top:2%;">
    <div class="dashboard-sidebar">
        <div class="profile-section">
            <h2 class="profile-name"><?php echo htmlspecialchars($name); ?></h2>
            <div class="profile-info">
                <div class="info-item">
                    <span class="icon mail-icon"></span>
                    <span><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="info-item">
                    <span class="icon phone-icon"></span>
                    <span><?php echo htmlspecialchars($contact); ?></span>
                </div>
                <hr>
            </div>
            <nav class="profile-nav">
                <a href="#" data-page="my-profile" class="nav-item active">
                    <span class="icon user-icon"></span>
                    <span>My Profile</span>
                </a>
                <a href="#" data-page="my-orders" class="nav-item">
                    <span class="icon shopping-bag-icon"></span>
                    <span>My Orders</span>
                </a>
                <a href="#" data-page="my-wishlist" class="nav-item">
                    <span class="icon heart-icon"></span>
                    <span>My Wishlist</span>
                </a>
                <!-- <a href="#" data-page="cb-wallet" class="nav-item">
                    <span class="icon wallet-icon"></span>
                    <span>CB Wallet</span>
                </a> -->
                <a href="#" data-page="logout" class="nav-item">
                    <span class="icon logout-icon"></span>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="dashboard-content-area">
        <div class="dashboard-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="user.php">My Account</a>
            <span>/</span>
            <span id="current-breadcrumb">CB Wallet</span>
        </div>
        <div class="dashboard-page">
            <!-- Dynamic content will be loaded here -->
        </div>
    </div>
</div>

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function () {
        const navItems = document.querySelectorAll('.nav-item');
        const currentBreadcrumb = document.getElementById('current-breadcrumb');
        const contentContainer = document.querySelector('.dashboard-page');
        let isLoading = false;

        function loadPage(page) {
            if (isLoading) return;
            isLoading = true;

            if (page === 'logout') {
                window.location.href = 'logout.php';
                return;
            }

            fetch(page + '.php')
                .then(response => response.text())
                .then(data => {
                    if (contentContainer) {
                        contentContainer.innerHTML = data;
                        attachEventListeners();
                    }
                })
                .catch(error => {
                    console.error('Error loading page:', error);
                    contentContainer.innerHTML = '<p>Error loading page. Please try again later.</p>';
                })
                .finally(() => {
                    isLoading = false;
                });
        }

        function attachEventListeners() {
            const profileForm = document.getElementById('profile-form');
            if (profileForm) {
                profileForm.removeEventListener('submit', submitFormHandler);
                profileForm.addEventListener('submit', submitFormHandler);
            }

            
        }

       async function submitFormHandler(e) {
    e.preventDefault();

    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    

    const errorContainer = document.getElementById('error-container');
    errorContainer.innerHTML = '';

    let isValid = true;

    clearErrors();

    if (!fullName) {
        showError('fullName', 'Full Name is required.');
        isValid = false;
    }

    if (!validateEmail(email)) {
        showError('email', 'Valid Email is required.');
        isValid = false;
    } 

    if (!validatePhone(phone)) {
        showError('phone', '10 Digits valid Phone number is required.');
        isValid = false;
    }

    if (!isValid) return;

    const formData = new FormData(e.target);
    fetch('user.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        errorContainer.innerHTML = data;
        if (data.includes('successfully')) {
            setTimeout(() => location.reload(), 1500);
        }
    })
    .catch(error => {
        errorContainer.innerHTML = "An error occurred.";
    });
}


function togglePasswordFields() {
    document.getElementById('password-fields').classList.toggle('hidden');
}

function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorElement = document.createElement('span');
    errorElement.style.color = 'red';
    errorElement.style.fontSize = '0.9em';
    errorElement.innerText = message;
    field.parentNode.appendChild(errorElement);
}

function clearErrors() {
    const errorElements = document.querySelectorAll('span[style="color: red; font-size: 0.9em;"]');
    errorElements.forEach(error => error.remove());
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePhone(phone) {
    return /^[0-9]{10}$/.test(phone);
}


        navItems.forEach(navItem => {
            navItem.addEventListener('click', function (e) {
                e.preventDefault();
                navItems.forEach(item => item.classList.remove('active'));
                this.classList.add('active');
                const page = this.getAttribute('data-page');
                loadPage(page);

                if (currentBreadcrumb) {
                    currentBreadcrumb.textContent = this.querySelector('span:last-child').textContent;
                }
            });
        });

        loadPage('my-profile');

        const defaultNavItem = document.querySelector('.nav-item[data-page="my-profile"]');
        if (defaultNavItem) {
            defaultNavItem.classList.add('active');
            if (currentBreadcrumb) {
                currentBreadcrumb.textContent = defaultNavItem.querySelector('span:last-child').textContent;
            }
        }

        attachEventListeners();
    });
})();


</script>  
    <style>
	@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

/* Base styles */



a {
  text-decoration: none;
  color: inherit;
}
html, body {



  -webkit-font-smoothing: antialiased;
  margin: 0;
  padding: 0;
  height: 100%;
  width: 100%;
  overflow-x: hidden;
}

button {
  cursor: pointer;
}

.hidden {
  display: none !important;
}

/* Dashboard Layout */
.dashboard-layout {
  display: flex;
  width: 100%;
  min-height: 100vh;
  margin: 0;
  background-color: #ffffff;
}

.dashboard-sidebar {
  width: 320px;
  background-color: #fff9f5;
  padding: 24px;
  border-right: 1px solid #f0e6e0;
  height: 80vh;
  position: sticky;
  top: 0;
  overflow-y: auto;
}

.dashboard-content-area {
  flex: 1;
  padding: 24px;
  min-height: 100vh;
}


/* Profile Form Styles */
.profile-form {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.form-group {
  margin-bottom: 20px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: #333;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"],
.form-group input[type="tel"],
.form-group input[type="date"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.radio-group {
  display: flex;
  gap: 20px;
}

.radio-group label {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}



/* Dashboard Breadcrumb */
.dashboard-breadcrumb {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}

.dashboard-breadcrumb a {
  color: hsl(20, 10%, 10%);
}

.dashboard-breadcrumb span {
  margin: 0 5px;
}

/* Profile Section */
.profile-section {
  display: flex;
  flex-direction: column;
}

.profile-name {
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #4a2d1d;
}

.profile-info {
  margin-bottom: 20px;
}

.info-item {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
  color: #666;
}

.info-item .icon {
  margin-right: 8px;
  color: #888;
}

.rewards-info {
  display: flex;
  justify-content: space-between;
  padding: 16px 0;
  border-top: 1px solid #f0e6e0;
  border-bottom: 1px solid #f0e6e0;
  margin-bottom: 20px;
}

.reward-level, .reward-points {
  display: flex;
  flex-direction: column;
}

.reward-level span:first-child,
.reward-points span:first-child {
  font-size: 14px;
  color: #888;
  margin-bottom: 4px;
}

.level-badge {
  display: flex;
  align-items: center;
}

.crown-icon {
  color: #E9B355;
  margin-right: 4px;
}

.points-value {
  font-weight: 500;
}

.profile-nav {
  display: flex;
  flex-direction: column;
}

.nav-item {
  display: flex;
  align-items: center;
  padding: 12px 8px;
  color: #666;
  text-decoration: none;
  border-radius: 4px;
  margin-bottom: 4px;
  transition: background-color 0.2s;
}

.nav-item.active {
  color: #4a2d1d;
  background-color: #f0e6e0;
  font-weight: 500;
}

.nav-item:hover {
  background-color: #f8f0e8;
}

.nav-item .icon {
  margin-right: 12px;
}

/* Wallet Balance */
.wallet-balance {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 24px;
  margin-bottom: 32px;
}

.wallet-balance h2 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 16px;
  color: #333;
}

.wallet-amount {
  font-size: 32px;
  font-weight: 700;
  color: #4a2d1d;
  margin-bottom: 16px;
}

.wallet-actions button {
  padding: 8px 16px;
  border: 1px solid #ddd;
  border-radius: 4px;
  background-color: white;
  color: #666;
  font-size: 14px;
  cursor: pointer;
  transition: background-color 0.2s;
}

.wallet-actions button:hover {
  background-color: #f5f5f5;
}

/* Wallet Features */
.wallet-features {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 32px;
}

.feature-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 24px;
  background-color: #fff;
  border-radius: 8px;
  border: 1px solid #eee;
  transition: transform 0.2s, box-shadow 0.2s;
}

.feature-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
}

.feature-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  background-color: #f8f0e8;
  border-radius: 50%;
  margin-bottom: 16px;
  color: #4a2d1d;
}

.feature-title {
  font-size: 15px;
  font-weight: 500;
  color: #333;
  text-align: center;
}

/* Gift Card Section */
.wallet-gift-card {
  background-color: #f8f0e8;
  border-radius: 8px;
  padding: 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 32px;
}

.wallet-gift-card h3 {
  font-size: 16px;
  font-weight: 600;
  color: #4a2d1d;
  margin: 0;
}

.wallet-gift-card button {
  padding: 8px 16px;
  background-color: #4a2d1d;
  border: none;
  border-radius: 4px;
  color: white;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
}

.wallet-gift-card button span {
  margin-right: 4px;
  font-size: 18px;
}

/* Notes Section */
.wallet-notes {
  background-color: #f8f9fa;
  border-radius: 8px;
  padding: 24px;
  margin-bottom: 32px;
}

.wallet-notes h3 {
  font-size: 16px;
  font-weight: 600;
  color: #333;
  margin-top: 0;
  margin-bottom: 16px;
}

.wallet-notes ul {
  padding-left: 20px;
  margin: 0;
}

.wallet-notes li {
  margin-bottom: 8px;
  color: #666;
  font-size: 14px;
}

.wallet-notes a {
  color: #4a2d1d;
  text-decoration: none;
}

/* Transactions Section */
.wallet-transactions {
  margin-top: 40px;
}

.wallet-transactions h2 {
  font-size: 20px;
  font-weight: 600;
  color: #333;
  margin-bottom: 16px;
}

.wallet-no-transactions {
  text-align: center;
  padding: 40px;
  background-color: #f8f9fa;
  border-radius: 8px;
  color: #666;
}

/* Empty State */
.empty-state {
  text-align: center;
  margin-top: 20px;
  padding: 40px;
}

.empty-state .icon {
  font-size: 4rem;
  color: #ccc;
  margin-bottom: 16px;
}

.empty-state p {
  margin-bottom: 8px;
  color: #666;
}

.browse-button {
  background-color: #4a2d1d;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  margin-top: 10px;
  cursor: pointer;
}

.browse-button:hover {
  background-color: #3a2318;
}

/* Address styles */
.address-content {
  text-align: center;
  padding: 40px;
}

.add-address-button {
  margin-top: 16px;
  padding: 10px 24px;
  background-color: #4a2d1d;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

/* Search Bar */
.search-bar {
  display: flex;
  margin-bottom: 24px;
  border: 1px solid #ddd;
  border-radius: 4px;
  overflow: hidden;
  max-width: 360px;
}

.search-input {
  flex: 1;
  padding: 10px 16px;
  border: none;
  font-size: 14px;
}

.search-input:focus {
  outline: none;
}

.search-button {
  background: white;
  border: none;
  padding: 0 16px;
  cursor: pointer;
}

.search-button:hover {
  background: #f5f5f5;
}

/* Icons using CSS */
.icon {
  display: inline-block;
  width: 20px;
  height: 20px;
  background-repeat: no-repeat;
  background-position: center;
  background-size: contain;
}

.mail-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23888888' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect width='20' height='16' x='2' y='4' rx='2'/%3E%3Cpath d='m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7'/%3E%3C/svg%3E");
}

.phone-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23888888' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z'/%3E%3C/svg%3E");
}

.user-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2'/%3E%3Ccircle cx='12' cy='7' r='4'/%3E%3C/svg%3E");
}

.shopping-bag-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z'/%3E%3Cpath d='M3 6h18'/%3E%3Cpath d='M16 10a4 4 0 0 1-8 0'/%3E%3C/svg%3E");
}

.shopping-bag-icon-large {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='%23cccccc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z'/%3E%3Cpath d='M3 6h18'/%3E%3Cpath d='M16 10a4 4 0 0 1-8 0'/%3E%3C/svg%3E");
  width: 48px;
  height: 48px;
}

.heart-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z'/%3E%3C/svg%3E");
}

.heart-icon-large {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='%23cccccc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z'/%3E%3C/svg%3E");
  width: 48px;
  height: 48px;
}

.map-pin-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z'/%3E%3Ccircle cx='12' cy='10' r='3'/%3E%3C/svg%3E");
}

.wallet-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 12a1 1 0 1 0 1 1 1 1 0 0 0-1-1Z'/%3E%3Cpath d='M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z'/%3E%3Cpath d='M12 4v9'/%3E%3C/svg%3E");
}

.crown-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23E9B355' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z'/%3E%3Cpath d='M19 16v6'/%3E%3Cpath d='M5 16v6'/%3E%3Cpath d='M3 16h18'/%3E%3C/svg%3E");
}

.crown-icon-large {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='%23cccccc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z'/%3E%3Cpath d='M19 16v6'/%3E%3Cpath d='M5 16v6'/%3E%3Cpath d='M3 16h18'/%3E%3C/svg%3E");
  width: 48px;
  height: 48px;
}

.gift-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 12v10H4V12'/%3E%3Cpath d='M2 7h20v5H2Z'/%3E%3Cpath d='M12 22V7'/%3E%3Cpath d='M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7Z'/%3E%3Cpath d='M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7Z'/%3E%3C/svg%3E");
}

.sparkles-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z'/%3E%3Cpath d='M5 3v4'/%3E%3Cpath d='M19 17v4'/%3E%3Cpath d='M3 5h4'/%3E%3Cpath d='M17 19h4'/%3E%3C/svg%3E");
}

.logout-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4'/%3E%3Cpolyline points='16 17 21 12 16 7'/%3E%3Cline x1='21' x2='9' y1='12' y2='12'/%3E%3C/svg%3E");
}

.refresh-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234a2d1d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8'/%3E%3Cpath d='M21 3v5h-5'/%3E%3Cpath d='M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16'/%3E%3Cpath d='M8 16H3v5'/%3E%3C/svg%3E");
}

.shopping-cart-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234a2d1d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='8' cy='21' r='1'/%3E%3Ccircle cx='19' cy='21' r='1'/%3E%3Cpath d='M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12'/%3E%3C/svg%3E");
}

.wallet2-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234a2d1d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 14h.01'/%3E%3Crect width='20' height='12' x='2' y='6' rx='2'/%3E%3Cpath d='M22 10h-7a2 2 0 0 0-2 2v0a2 2 0 0 0 2 2h7'/%3E%3C/svg%3E");
}

.search-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23666666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E");
}

@media (max-width: 768px) {
  .dashboard-layout {
    flex-direction: column;
  }
  
  .dashboard-sidebar {
    width: auto;
    height: auto;
    position: relative;
    border-right: none;
    border-bottom: 1px solid #f0e6e0;
  }
  
  .wallet-features {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .wallet-gift-card {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .wallet-gift-card button {
    margin-top: 16px;
  }
  
  .form-row {
    grid-template-columns: 1fr;
  }
}
.dashboard-page {
  flex: 2;
  padding: 24px;
  min-height: 100vh;
  width: 120%; /* Ensure it takes the full width */
  box-sizing: border-box; /* Include padding in the width calculation */
}

.dashboard-breadcrumb {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
  font-size: 18px;
  color: #666;
}

.dashboard-breadcrumb a {
  color: #4a2d1d;
  text-decoration: none;
}

.dashboard-breadcrumb span {
  margin: 0 5px;
  color: #888;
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

  .message {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px;
    border-radius: 5px;
    font-size: 16px;
    display: none;
    z-index: 1000;
  }
  .success {
    background-color: #4CAF50;
    color: white;
  }
  .error {
    background-color: #f44336;
    color: white;
  }

	</style>

<?php
include 'footer.php';
?>