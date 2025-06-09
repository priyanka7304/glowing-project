<?php
require 'vendor/autoload.php'; 

include 'conn.php';
include 'header.php';
use Razorpay\Api\Api;

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's saved addresses
$sqli = "SELECT * FROM customer_address_tbl WHERE cid = '$user_id'";
$result = mysqli_query($conn, $sqli);


?>

<style>
    /* Base styles */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      
      font-size: 16px;
      line-height: 1.5;
      color: #333;
      background-color: #fff;
    }

    /* Container styles */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 16px;
    }

    /* Checkout page styles */
    .checkout-page {
      min-height: 100vh;
      background-color: #fff;
    }

    .checkout-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 32px;
      padding: 32px 0;
    }

    @media (min-width: 992px) {
      .checkout-grid {
        grid-template-columns: 2fr 1fr;
      }
    }

    /* Address cards styles */
    .address-cards-container {
      margin-bottom: 32px;
    }

    .form-title {
      font-size: 24px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 24px;
    }

    .address-cards {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      margin-bottom: 32px;
    }

    @media (min-width: 768px) {
      .address-cards {
        grid-template-columns: 1fr 1fr;
      }
    }

    .address-card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 20px;
      background-color: #fff;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      transition: all 0.2s ease-in-out;
    }

    .address-card:hover {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .address-card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .address-card-name {
      font-size: 18px;
      font-weight: 500;
      color: #1a1a1a;
    }

    .address-type-tag {
      background-color: #d9b9a1;
      color: #fff;
      padding: 4px 12px;
      border-radius: 9999px;
      font-size: 14px;
      font-weight: 500;
    }

    .address-card-details {
      margin-bottom: 16px;
    }

    .address-card-details p {
      margin-bottom: 4px;
      color: #4b5563;
    }

    .change-address-btn {
      width: 100%;
      padding: 10px;
      background-color: #fff;
      border: 1px solid #d1d5db;
      border-radius: 4px;
      color: #1a1a1a;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    .change-address-btn:hover {
      background-color: #f9fafb;
      border-color: #9ca3af;
    }

    .add-address-card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 20px;
      background-color: #fff;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      height: 100%;
      min-height: 180px;
      transition: all 0.2s ease-in-out;
    }

    .add-address-card:hover {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .add-icon {
      color: #d946ef;
      width: 35px;
      height: 35px;
      margin-bottom: 12px;
    }

    .add-address-card p {
      color: black;
      font-weight: 500;
      font-size: 16px;
    }

    .proceed-btn-container {
      display: flex;
      justify-content: flex-start;
    }

    .proceed-btn {
      background-color: black;
      color: #fff;
      padding: 12px 24px;
      border-radius: 0;
      font-weight: 500;
      cursor: pointer;
      border: none;
      font-size: 16px;
      transition: background-color 0.2s;
    }

    .proceed-btn:hover {
      background-color: black;
    }

    @media (max-width: 640px) {
      .proceed-btn {
        width: 100%;
      }
    }

    /* Modal styles for address form */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 50;
      display: none;
    }

    .address-form-modal {
      background-color: #fff;
      border-radius: 8px;
      padding: 24px;
      width: 90%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
    }

    .address-form-modal h2 {
      font-size: 20px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 20px;
    }

    .modal-buttons {
      display: flex;
      margin-top: 20px;
      justify-content: flex-end;
    }

    .cancel-btn {
      background-color: #fff;
      color: #4b5563;
      border: 1px solid #d1d5db;
      padding: 8px 16px;
      margin-right: 12px;
      border-radius: 4px;
      cursor: pointer;
    }

    .save-btn {
      background-color: black;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 4px;
      cursor: pointer;
    }

    /* Form styles */
    .form-fields {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .name-row {
      display: grid;
      grid-template-columns: 1fr;
      gap: 16px;
    }

    @media (min-width: 768px) {
      .name-row {
        grid-template-columns: 1fr 1fr;
      }
    }

    .checkout-input {
      width: 100%;
      height: 40px;
      padding: 8px 12px;
      font-size: 16px;
      border: 1px solid #d1d5db;
      border-radius: 4px;
      transition: all 0.2s ease-in-out;
    }

    .checkout-input:focus {
      outline: none;
      border-color: #9ca3af;
      box-shadow: 0 0 0 1px #9ca3af;
    }

    .checkout-input::placeholder {
      color: #6b7280;
    }

    .checkout-select {
      width: 100%;
      height: 40px;
      padding: 8px 12px;
      font-size: 16px;
      border: 1px solid #d1d5db;
      border-radius: 4px;
      background-color: #fff;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
    }

    .checkout-select:focus {
      outline: none;
      border-color: #9ca3af;
      box-shadow: 0 0 0 1px #9ca3af;
    }

    .address-type-title {
      font-size: 18px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 12px;
    }

    .address-type-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .address-type-btn {
      padding: 4px 24px;
      border-radius: 9999px;
      border: 1px solid #d1d5db;
      background-color: #fff;
      color: #4b5563;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    .address-type-btn:hover {
      background-color: black;
      color: #fff;
      border-color: #d9b9a1;
    }

    .address-type-btn.active {
      background-color: black;
      color: #fff;
      border-color: #d9b9a1;
    }

    /* Shopping bag summary styles */
    .checkout-summary {
      background-color: #f9fafb;
      padding: 24px;
      height: fit-content;
    }

    .summary-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }

    .bag-title {
      display: flex;
      align-items: center;
    }

    .bag-icon {
      height: 20px;
      width: 20px;
      margin-right: 8px;
      color: #1f2937;
    }

    .bag-title h2 {
      font-size: 18px;
      font-weight: 500;
      color: #1a1a1a;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: #6b7280;
      cursor: pointer;
    }

    .toggle-btn:hover {
      color: #1f2937;
    }

    .chevron-icon {
      height: 20px;
      width: 20px;
    }

    .bag-content {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .bag-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }

    .item-image {
      flex-shrink: 0;
      width: 90px;
      height: 90px;
      background-color: #e5e7eb;
      border-radius: 4px;
      overflow: hidden;
    }

    .item-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .item-details {
      flex: 1;
      min-width: 0;
    }

    .item-details h3 {
      font-size: 14px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .item-details p {
      font-size: 14px;
      color: #4b5563;
      margin-bottom: 2px;
    }

    .item-price {
      flex-shrink: 0;
      text-align: right;
    }

    .item-price .price {
      font-size: 16px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .item-price .quantity {
      font-size: 15px;
      color: #4b5563;
    }


    .price-details h3 {
      font-size: 18px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 16px;
    }

    .reward-points {
      background-color: #efffef;
      padding: 12px;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
    }

    .reward-icon {
      color: #f59e0b;
      margin-right: 8px;
    }

    .reward-points p {
      font-size: 14px;
      color: #1f2937;
    }

    .price-breakdown {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .price-row {
      display: flex;
      justify-content: space-between;
    }

    .price-row p {
      font-size: 14px;
      color: #4b5563;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      font-weight: 500;
      padding-top: 8px;
      border-top: 1px solid #e5e7eb;
      margin-top: 8px;
    }

    .total-row p {
      font-size: 16px;
      color: #1a1a1a;
    }

    /* SVG icon styles */
    .svg-icon {
      display: inline-block;
      width: 20px;
      height: 20px;
      stroke-width: 2;
      stroke: currentColor;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .plus-icon {
      display: inline-block;
      width: 32px;
      height: 32px;
      stroke-width: 2;
      stroke: black;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .hide {
      display: none;
    }
	.address-card.selected {
  border: 2px solid #3d1c1c;
  background-color: #f9fafb;
}
  </style>
<body>
  
  <div class="checkout-page">
    <div class="container">
      <div class="checkout-grid">
        <!-- Shipping Address Cards (Left Side) -->
     <div class="address-cards-container">
          <h1 class="form-title">Shipping Address</h1>

          <div class="address-cards" >
             <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <!-- Dynamic Address Card -->
            <div class="address-card" data-address-id="<?php echo $row['caid']; ?>">
              <div class="address-card-header">
                <h3 class="address-card-name"><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></h3>
              </div>
              <div class="address-card-details">
                <p><?php echo htmlspecialchars($row['building_name'] . ', ' . $row['area']); ?></p>
                <p><?php echo htmlspecialchars($row['city'] . ', ' . $row['state'] . ' ' . $row['pincode']); ?></p>
                <p>Mobile: <?php echo htmlspecialchars($row['phone_no']); ?></p>
              </div>
			  <form method="POST">
					<input type="hidden" name="caid" value="<?php echo $row['caid']; ?>">
					<button type="button" class="change-address-btn" name="change_btn" >Change Address</button>
					<button type="button" class="select-address-btn" data-address-id="<?php echo $row['caid']; ?>">Select Address</button>
				</form>

            </div>
            <?php
                }
            } else {
                echo "<p>No saved addresses found. Please add a new address.</p>";
            }
            ?>

            <!-- Add New Address Card -->
                        <!-- Add New Address Card -->
                        <div class="add-address-card" id="add-address-card">
              <svg class="plus-icon" viewBox="0 0 24 24">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
              </svg><br>
              <p>Add New Address</p>
            </div>
          </div>
<form action="post">
          <!-- Proceed to Payment Button -->
            <!-- Proceed to Payment Button -->
            <input type="hidden" name="address_id" id="selected-address-id">

          <div class="proceed-btn-container">
            <button type="button" class="proceed-btn" disabled>
              Proceed To Payment
            </button>
			</div>
        </div>
        </form>
       <?php
$str = "SELECT cart_tbl.*, product_tbl.pname, product_tbl.price, product_tbl.image,
           c.name AS category_name, b.bname AS brand_name, cd.name AS shade_name, cd.hex_value AS shade_hex,
           a.name AS admin_name
    FROM cart_tbl
    JOIN product_tbl ON cart_tbl.pid = product_tbl.pid
    JOIN sub_category sc ON product_tbl.subcat_id = sc.subcat_id
    JOIN category c ON sc.cat_id = c.cat_id
    LEFT JOIN brand_tbl b ON product_tbl.brand_id = b.brand_id
    LEFT JOIN color_tbl ct ON cart_tbl.shade_id = ct.color_id
    LEFT JOIN color_details cd ON ct.color_details = cd.id
    LEFT JOIN admin_tbl a ON product_tbl.admin_id = a.admin_id
    WHERE cart_tbl.cid = $user_id";
$data = mysqli_query($conn, $str);
$totalAmount = 0;
?>
<!-- Shopping Bag Summary -->
<div class="checkout-summary">
    <div class="summary-header">
        <div class="bag-title">
            <span class="header__account--btn__icon">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.25 7.66667V4.33333C12.25 3.44928 11.8549 2.60143 11.1517 1.97631C10.4484 1.35119 9.49456 1 8.5 1C7.50544 1 6.55161 1.35119 5.84835 1.97631C5.14509 2.60143 4.75 3.44928 4.75 4.33333V7.66667M1.9375 6H15.0625L16 16H1L1.9375 6Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h2>&nbsp;&nbsp;In Your Bag</h2>
        </div>
    </div>

    <div id="bag-content" class="bag-content">
    <div class="product-list-scroll">
        <br>
        <?php 
        $totalAmount = 0; // Initialize total amount
        while ($row = mysqli_fetch_array($data)) {
            $productTotal = $row['price'] * $row['qty'];
            $totalAmount += $productTotal;
			 $shadeInfo = !empty($row['shade_name']) 
    ? "<div class='shade' style='font-size: 16px;'><b>Shade:</b> {$row['shade_name']} 
    <br><b>Color:</b> 
    <span style='background-color: {$row['shade_hex']}; width: 18px; height: 18px; border-radius: 50%; display: inline-flex; margin-left: 8px; border: 1.5px solid #ddd; align-items: center; justify-content: center;'></span>
    </div>" 
    : '';
        ?>
        <div class="bag-item">
            <div class="item-image">
                <img src="<?php echo $laravelBaseUrl . $row['image']; ?>" alt="Product">
            </div>
            <div class="item-details">
                <h3><?php echo $row['pname']; ?></h3>
                <p class="category">Category: <?php echo !empty($row['category_name']) ? $row['category_name'] : "N/A"; ?></p>
                <div class="brand" style="font-size: 16px;">
    Brand:  
    <?php  
    if (!empty($row['admin_name'])) { 
        echo $row['admin_name']; 
    } elseif (!empty($row['brand_name'])) { 
        echo $row['brand_name'];
    } else { 
        echo "N/A"; 
    }
    ?>
</div>
<?php echo $shadeInfo ?>
            </div>
            <div class="item-price">
                <p class="price">₹<?php echo number_format($row['price'], 2); ?></p>
                <p class="quantity">Qty: <?php echo $row['qty']; ?></p>
            </div>
        </div>
        <br>
        <hr>
        <?php } ?>
    </div>
</div>



        <!-- Coupon Section -->
        <div class="coupon-section">
            <h3>Apply Coupon</h3>
            <div class="coupon-input">
                <input type="text" id="coupon-code" placeholder="Enter Coupon Code">
                <button id="apply-coupon" >Apply</button>
            </div>
            <p id="coupon-message"></p>
        </div>

        <div class="price-details">
            <h3>Price Details</h3>
            <div class="price-breakdown">
                <div class="price-row">
                    <p>Bag MRP</p>
                    <p id="bag-mrp">₹<?php echo number_format($totalAmount, 2); ?></p>
                </div>
                <div class="discount-row" style="display: none;">
                    <p>Discount</p>
                    <p id="discount-amount" style="margin-left: 200px;">- ₹0</p>
                </div>
				<!-- <div class="delivery-row" style="display: flex;">
					<span>Delivery Charge</span>
					<span id="delivery-charge" style="margin-left: 180px;font-weight: 600;">₹55</span>
				</div> -->
				
                <div class="total-row">
                    <p>Total Amount</p>
                    <p id="total-amount">₹<?php echo number_format($totalAmount, 2); ?></p>
                </div>
                
            </div>
        </div>
    </div>
</div>
</div>
</div>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
// Function to calculate and update all amounts
function updateOrderTotals() {
    const bagMrp = parseFloat(document.getElementById("bag-mrp").textContent.replace('₹', '').replace(',', ''));
    const couponCode = document.getElementById("coupon-code").value.trim();
    const DELIVERY_THRESHOLD = 500;
    const DELIVERY_CHARGE = 40;
    
    // Get current discount (or 0 if none)
    const discountText = document.getElementById("discount-amount").textContent;
    const currentDiscount = discountText.includes('- ₹') ? 
        parseFloat(discountText.replace('- ₹', '')) : 0;

    // Calculate amounts
    const subtotalAfterDiscount = bagMrp - currentDiscount;
    const deliveryAmount = subtotalAfterDiscount < DELIVERY_THRESHOLD ? DELIVERY_CHARGE : 0;
    const finalTotal = subtotalAfterDiscount;

    // Update UI
    // document.getElementById("delivery-charge").textContent = `₹${deliveryAmount.toFixed(2)}`;
    document.getElementById("total-amount").textContent = `₹${finalTotal.toFixed(2)}`;
    document.querySelector(".delivery-row").style.display = "flex";
}

// Apply coupon code
document.getElementById("apply-coupon").addEventListener("click", function () {
    const couponCodeInput = document.getElementById("coupon-code");
    const couponCode = couponCodeInput.value.trim();
    const bagMrp = parseFloat(document.getElementById("bag-mrp").textContent.replace('₹', '').replace(',', ''));
    const couponMessage = document.getElementById("coupon-message");
    const userId = <?php echo $user_id; ?>;

    // If coupon code is empty, show error and exit
    if (couponCode === "") {
        couponMessage.textContent = "Please enter a coupon code";
        couponMessage.style.color = "red";

        // Reset discount UI just in case
        document.getElementById("discount-amount").textContent = "- ₹0.00";
        document.querySelector(".discount-row").style.display = "none";

        updateOrderTotals();
        return;
    }

    fetch('log_coupon_usage.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `user_id=${userId}&coupon_code=${encodeURIComponent(couponCode)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.valid) {
            let discount = 0;
            if (data.discount_type === "percentage") {
                discount = bagMrp * (data.discount_value / 100);
                couponMessage.textContent = `Coupon applied! ${data.discount_value}% discount applied.`;
            } else if (data.discount_type === "fixed") {
                discount = Math.min(data.discount_value, bagMrp);
                couponMessage.textContent = `Coupon applied! ₹${data.discount_value} discount applied.`;
            }
            couponMessage.style.color = "green";

            document.getElementById("discount-amount").textContent = `- ₹${discount.toFixed(2)}`;
            document.querySelector(".discount-row").style.display = "flex";
        } else {
            couponMessage.textContent = "Invalid coupon code!";
            couponMessage.style.color = "red";

            document.getElementById("discount-amount").textContent = "- ₹0.00";
            document.querySelector(".discount-row").style.display = "none";
        }

        updateOrderTotals();
    })
    .catch(error => {
        console.error('Error:', error);
        updateOrderTotals();
    });
});

// Automatically remove discount when coupon is cleared
document.getElementById("coupon-code").addEventListener("input", function () {
    const couponCode = this.value.trim();
    const couponMessage = document.getElementById("coupon-message");

    if (couponCode === "") {
        couponMessage.textContent = "Coupon removed.";
        couponMessage.style.color = "orange";

        document.getElementById("discount-amount").textContent = "- ₹0.00";
        document.querySelector(".discount-row").style.display = "none";

        updateOrderTotals();
    }
});

// Initial calculation when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateOrderTotals();
});
// Expected Delivery Date Calculation


document.addEventListener('DOMContentLoaded', function () {
    const proceedBtn = document.querySelector('.proceed-btn');
    const selectedAddressIdField = document.createElement('input');
    selectedAddressIdField.type = 'hidden';
    selectedAddressIdField.id = 'selected-address-id';
    document.body.appendChild(selectedAddressIdField);

    let selectedAddressId = null;

    // Disable proceed button initially
    proceedBtn.disabled = true;
    proceedBtn.style.opacity = '0.5'; // Visual feedback when disabled

    // Function to check address selection and update proceed button
    function checkAddressSelection() {
        if (selectedAddressId) {
            proceedBtn.disabled = false;
            proceedBtn.style.opacity = '1'; // Enable button visually
        } else {
            proceedBtn.disabled = true;
            proceedBtn.style.opacity = '0.5'; // Keep button disabled
        }
    }

    // Click event to select an address
    document.addEventListener('click', function (event) {
        const addressCard = event.target.closest('.address-card');
        if (addressCard) {
            selectedAddressId = addressCard.dataset.addressId;
            selectedAddressIdField.value = selectedAddressId;

            // Remove 'selected' class from all address cards
            document.querySelectorAll('.address-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Add 'selected' class to the clicked address
            addressCard.classList.add('selected');

            checkAddressSelection(); // Validate proceed button
        }
    });

    // Show error if no address is selected on "Proceed" button click
    /*proceedBtn.addEventListener('click', function (event) {
        if (!selectedAddressId) {
            event.preventDefault();
            alert('Please select a delivery address before proceeding to payment.');
        } else {
            console.log("Proceeding with address ID:", selectedAddressId);
            // Redirect to the next page or perform further action
        }
    });*/

    checkAddressSelection(); // Ensure button state is set correctly on load
});

</script>

<style>
.checkout-summary {
    background: ghostwhite;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.summary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 10px;
}

.bag-item {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 10px;
}

.item-image img {
    border-radius: 5px;
    object-fit: cover;
}

.item-details h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 3px;
}

.item-price {
    margin-left: auto;
    text-align: right;
}

.coupon-section {
    margin: 20px 0;
}

.coupon-input {
    display: flex;
    gap: 10px;
}

.coupon-input input {
    flex: 1;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.coupon-input button {
    background: black;
    color: white;
    padding: 8px 15px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

.delivery-date {
    font-weight: bold;
    color: #444;
    margin-top: 10px;
}

.product-list-scroll {
    max-height: 280px; /* Limit height to enable scrolling */
    overflow-y: auto; /* Allow vertical scrolling */
    padding-right: 5px;
}

/* Custom Scrollbar Styling */
.product-list-scroll::-webkit-scrollbar {
    width: 5px;
}

.product-list-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.product-list-scroll::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.product-list-scroll::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.address-card.selected {
    border: 2px solid #007BFF; /* Highlight selected address */
}

</style>
  <!-- Model -->
<div class="modal-overlay" id="address-modal">
  <div class="address-form-modal">
    <form id="address-form" method="POST">
  <input type="hidden" id="caid" name="caid" value="">
  <div class="form-fields">
    <div class="name-row">
      <input type="text" id="first-name" name="first_name" placeholder="First Name *" class="checkout-input" />
      <input type="text" id="last-name" name="last_name" placeholder="Last Name *" class="checkout-input" />
    </div>
    <div class="name-row">
      <input type="text" id="mobile-number" name="phone_no" placeholder="Mobile Number *" class="checkout-input" />
      <input type="text" id="pincode-field" name="pincode" placeholder="ZIP / Postal Code *" class="checkout-input" />
    </div>
    <div class="name-row">
      <input type="text" id="city-field" name="city" placeholder="City *" class="checkout-input" readonly />
      <input type="text" id="state-field" name="state" placeholder="State *" class="checkout-input" readonly />
    </div>
    <div class="name-row">
      <input type="text" id="country-field" name="country" placeholder="Country *" class="checkout-input" readonly />
      <input type="text" id="house-field" name="building_name" placeholder="House no, Building name *" class="checkout-input" />
    </div>
    <input type="text" id="address-field" name="area" placeholder="Area *" class="checkout-input" />
    <div class="modal-buttons">
      <button id="cancel-btn" class="cancel-btn" type="button">Cancel</button>
      <button id="save-btn" class="save-btn" type="button">Save Address</button>
    </div>
  </div>
</form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const addressModal = document.getElementById('address-modal');
  const addAddressCard = document.getElementById('add-address-card');
  const cancelBtn = document.getElementById('cancel-btn');
  const saveBtn = document.getElementById('save-btn');
  const firstNameField = document.getElementById('first-name');
  const lastNameField = document.getElementById('last-name');
  const mobileNumberField = document.getElementById('mobile-number');
  const pincodeField = document.getElementById('pincode-field');
  const cityField = document.getElementById('city-field');
  const stateField = document.getElementById('state-field');
  const countryField = document.getElementById('country-field');
  const houseField = document.getElementById('house-field');
  const addressField = document.getElementById('address-field');
  const caidField = document.getElementById('caid');
  const proceedBtn = document.querySelector('.proceed-btn');
  const selectedAddressIdField = document.createElement('input');
  selectedAddressIdField.type = 'hidden';
  selectedAddressIdField.id = 'selected-address-id';
  document.body.appendChild(selectedAddressIdField);

  let selectedAddressId = null;

    document.querySelectorAll(".select-address-btn").forEach(button => {
        button.addEventListener("click", function () {
            let addressId = this.getAttribute("data-address-id");
            proceedBtn.removeAttribute("disabled");
            proceedBtn.setAttribute("data-selected-address", addressId);
        });
    });

//     proceedBtn.addEventListener("click", function () {
      
//         let addressId = selectedAddressId;

//         if (!addressId) {
//             alert("Please select a shipping address.");
//             return;
//         }

    
// //     fetch("insert_order.php", {
// //     method: "POST",
// //     headers: { "Content-Type": "application/x-www-form-urlencoded" },
// //     body: "address_id=" + addressId
// // })
// .then(response => response.text())
// .then(text => {
//         let data = JSON.parse(text);  // Convert text to JSON
//     if (data.success) {
//         let options = {
//             "key": "rzp_test_lP7c4T9H5YGiXt", // Replace with your Razorpay key
//             "amount": data.amount * 100, // Convert amount to paise
//             "currency": "INR",
//             "name": "GLOWING",
//             "description": "Order Payment",
//             "order_id": data.razorpay_order_id, // Razorpay order ID from backend
//             "handler": function (response) {
//                 fetch("insert_payment.php", {
//                     method: "POST",
//                     headers: { "Content-Type": "application/x-www-form-urlencoded" },
//                     body: "order_id=" + data.order_id + 
//                           "&razorpay_payment_id=" + response.razorpay_payment_id +
//                           "&razorpay_order_id=" + response.razorpay_order_id +
//                           "&razorpay_signature=" + response.razorpay_signature +
//                           "address_id=" + addressId
//                 })
//                 .then(res => res.json())
//                 .then(result => {
//                     if (result.success) {
//                         alert("Payment Successful!");
//                         window.location.href = "invoice.php?order_id=" + data.order_id;
//                     } else {
//                         alert("Payment Failed: " + result.message);
//                     }
//                 })
//                 .catch(error => console.error("Verification Error:", error));
//             },
//             "prefill": {
//                 "name": data.user_name,
//                 "email": data.user_email,
//                 "contact": data.user_phone
//             },
//             "theme": { "color": "#3399cc" }
//         };

//         let rzp = new Razorpay(options);
//         rzp.open();
//     } else {
//         alert("Error: " + data.message);
//     }
// })

   // });

//    proceedBtn.addEventListener("click", function () {
//     let addressId = selectedAddressId;

//     if (!addressId) {
//         alert("Please select a shipping address.");
//         return;
//     }

//     let options = {
//         "key": "rzp_test_lP7c4T9H5YGiXt", // Replace with your Razorpay key
//         "amount": 100 * 100, // Set amount dynamically if needed (in paise)
//         "currency": "INR",
//         "name": "GLOWING",
//         "description": "Order Payment",
//         "handler": function (response) {
//             // Insert order & payment details in `insert_payment.php`
//             fetch("insert_payment.php", {
//                 method: "POST",
//                 headers: { "Content-Type": "application/x-www-form-urlencoded" },
//                 body: new URLSearchParams({
//                     "razorpay_payment_id": response.razorpay_payment_id,
//                     "razorpay_order_id": response.razorpay_order_id,
//                     "razorpay_signature": response.razorpay_signature,
//                     "address_id": addressId
//                 })
//             })
//             .then(res => res.json())
//             .then(result => {
//                 if (result.success) {
//                     alert("Payment Successful! Order Placed.");
//                     window.location.href = "invoice.php?order_id=" + result.order_id;
//                 } else {
//                     alert("Payment Failed: " + result.message);
//                 }
//             })
//             .catch(error => console.error("Verification Error:", error));
//         },
//         "prefill": {
//             "name": "John Doe", // Fetch from user data dynamically
//             "email": "johndoe@example.com",
//             "contact": "9999999999"
//         },
//         "theme": { "color": "#3399cc" }
//     };

//     let rzp = new Razorpay(options);
//     rzp.open();
// });

proceedBtn.addEventListener("click", function (event) {
    event.preventDefault(); // Prevent any default action

    let addressId = selectedAddressId;
    const selectedAddress = document.querySelector('.address-card.selected');

    let totalAmountText = document.getElementById("total-amount").innerText;
    let totalAmount = parseFloat(totalAmountText.replace("₹", "").replace(",", "")) *100; // Convert to paise
    let discountAmountText = document.getElementById("discount-amount").innerText;
    let discountAmount = parseFloat(discountAmountText.replace("- ₹", "").replace(",", "")) *100; // Convert to paise
   
    if (!addressId) {
        alert("Please select a shipping address.");
        return;
    }

    if (!selectedAddress) {
      alert('Please select a delivery address before proceeding to payment.');
      return false; // Prevent further action
    }
    
    // You can redirect the user to the payment page here or submit the form
  
    // Create an order on the server and get Razorpay order_id
    fetch("insert_order.php", { // Ensure you have this PHP file to generate order_id
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ "amount": totalAmount , "currency": "INR" })
    })
    .then(res => res.json())
    .then(orderData => {
        if (!orderData.success) {
            alert("Error creating order: " + orderData.message);
            return;
        }

   let audio = new Audio('pay.mp3'); // Payment Sound

let options = {
    "key": "rzp_test_lP7c4T9H5YGiXt",
    "amount": totalAmount,
    "discount":discountAmount,
    "currency": "INR",
    "name": "GLOWING",
    "description": "Order Payment",
    "order_id": orderData.order_id, // Razorpay Order ID from server
    "handler": function (response) {
        
        // ✅ Show Processing SweetAlert
        Swal.fire({
            icon: 'info',
            title: 'Processing Payment...',
            text: 'Please wait while we verify your payment.',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch("insert_payment.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                "amount": totalAmount,
                "discount":discountAmount,
                "razorpay_payment_id": response.razorpay_payment_id,
                "razorpay_order_id": response.razorpay_order_id,
                "razorpay_signature": response.razorpay_signature,
                "address_id": addressId
            })
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                
                // ✅ Play Payment Sound
                audio.play();

                // ✅ Show Success SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: 'Payment Successful!',
                    text: 'Order Placed Successfully.',
                    timer: 2000,
                    showConfirmButton: false
                });

                // ✅ Redirect to Invoice Page
                setTimeout(() => {
                    window.location.href = "invoice.php?order_id=" + result.order_id;
                }, 2000);

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed!',
                    text: result.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Payment Error!',
                text: 'Something went wrong. Please try again later.'
            });
            console.error("Verification Error:", error);
        });
    },
    "theme": { "color": "#3399cc" }
};

let rzp = new Razorpay(options);
rzp.open();

    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Server Error!',
            text: 'Failed to create order. Please try again.'
        });
        console.error("Order Creation Error:", error);
    });
});

  // Open Address Modal
  function openAddressModal(address = null) {
    if (address) {
      console.log('Populating Address:', address); // Debug: Log the address being populated
      caidField.value = address.caid || '';
      firstNameField.value = address.first_name || '';
      lastNameField.value = address.last_name || '';
      mobileNumberField.value = address.phone_no || '';
      pincodeField.value = address.pincode || '';
      cityField.value = address.city || '';
      stateField.value = address.state || '';
      countryField.value = address.country || 'India';
      houseField.value = address.building_name || '';
      addressField.value = address.area || '';
    } else {
      clearFormFields();
    }
    addressModal.style.display = 'flex';
  }

  // Clear Form Fields
  function clearFormFields() {
    caidField.value = '';
    firstNameField.value = '';
    lastNameField.value = '';
    mobileNumberField.value = '';
    pincodeField.value = '';
    cityField.value = '';
    stateField.value = '';
    countryField.value = '';
    houseField.value = '';
    addressField.value = '';
  }

  // Close Address Modal
  function closeAddressModal() {
    addressModal.style.display = 'none';
  }

  // Event Listeners
  addAddressCard.addEventListener('click', () => openAddressModal());

  document.addEventListener('click', function (event) {
    if (event.target.classList.contains('change-address-btn')) {
      const addressCard = event.target.closest('.address-card');
      const addressId = addressCard.dataset.addressId;

      fetch(`fetch_addresses.php?caid=${addressId}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`Network response was not ok. Status: ${response.status}`);
          }
          return response.json();
        })
        .then(address => {
          console.log('Fetched Address:', address); // Debug: Log the fetched address
          if (address && addressId) {
            openAddressModal(address);
          } else {
            console.error('Invalid address data:', address);
            alert('Failed to fetch address details. Please try again.');
          }
        })
        .catch(error => {
          console.error('Error fetching address:', error);
          alert('Failed to fetch address details. Please check the console for more information.');
        });
    }

    if (event.target.closest('.address-card')) {
      const addressCard = event.target.closest('.address-card');
      const addressId = addressCard.dataset.addressId;
      selectedAddressIdField.value = addressId;
      selectedAddressId = addressId;
      proceedBtn.disabled = false;

      // Highlight the selected address card
      document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('selected');
      });
      addressCard.classList.add('selected');
    }
  });

  cancelBtn.addEventListener('click', closeAddressModal);

  saveBtn.addEventListener('click', function () {
    if (validateForm()) {

      const formData = new FormData(document.getElementById('address-form'));
      const xhr = new XMLHttpRequest();
      xhr.open('POST', 'add_address.php', true);
      xhr.onload = function () {
        if (xhr.status === 200) {
          const response = JSON.parse(xhr.responseText);
          if (response.success) {
            closeAddressModal();
            fetchAddresses();
          } else {
            alert('Error: ' + response.message);
          }
        } else {
          alert('Error: ' + xhr.statusText);
        }
      };
      xhr.send(formData);
    }
  });

  // Validate Form
  function validateForm() {
    let isValid = true;

    if (!firstNameField.value.trim()) {
      showError(firstNameField, 'First Name is required.');
      isValid = false;
    } else {
      clearError(firstNameField);
    }

    if (!lastNameField.value.trim()) {
      showError(lastNameField, 'Last Name is required.');
      isValid = false;
    } else {
      clearError(lastNameField);
    }

    const mobileNumber = mobileNumberField.value.trim();
    if (!mobileNumber) {
      showError(mobileNumberField, 'Mobile Number is required.');
      isValid = false;
    } else if (!/^\d{10}$/.test(mobileNumber)) {
      showError(mobileNumberField, 'Mobile Number must be 10 digits.');
      isValid = false;
    } else {
      clearError(mobileNumberField);
    }

    const pincode = pincodeField.value.trim();
    if (!pincode) {
      showError(pincodeField, 'PIN code is required.');
      isValid = false;
    } else if (!/^\d{6}$/.test(pincode)) {
      showError(pincodeField, 'PIN code must be 6 digits.');
      isValid = false;
    } else {
      clearError(pincodeField);
    }

    if (!houseField.value.trim()) {
      showError(houseField, 'House no, Building name is required.');
      isValid = false;
    } else {
      clearError(houseField);
    }

    if (!addressField.value.trim()) {
      showError(addressField, 'Area is required.');
      isValid = false;
    } else {
      clearError(addressField);
    }

    if (!cityField.value.trim() || !stateField.value.trim() || !countryField.value.trim()) {
      showError(pincodeField, 'Please enter a valid PIN code to auto-fill city, state, and country.');
      isValid = false;
    } else {
      clearError(pincodeField);
    }

    return isValid;
  }

  // Show Error Message
  function showError(field, message) {
    clearError(field);
    field.style.borderColor = 'red';
    field.placeholder = message;
    field.classList.add('error-placeholder');
  }

  // Clear Error Message
  function clearError(field) {
    field.style.borderColor = '';
    field.placeholder = field.dataset.originalPlaceholder || '';
    field.classList.remove('error-placeholder');
  }

  document.querySelectorAll('.checkout-input').forEach(field => {
    field.dataset.originalPlaceholder = field.placeholder;
  });

  function getAddressFromPincode() {
    const pincode = pincodeField.value.trim();
    if (!pincode) {
      showError(pincodeField, 'Please enter a PIN code first.');
      return;
    }

    const apiKey = 'AIzaSyDtaPw2u803RTTml5rvNk1cfYLmPpR0S70';
    const url = `https://maps.googleapis.com/maps/api/geocode/json?address=${encodeURIComponent(pincode)}&key=${apiKey}`;

    fetch(url)
      .then(response => response.json())
      .then(data => {
        if (data.status === "OK" && data.results.length > 0) {
          const addressComponents = data.results[0].address_components;
          let city = '';
          let state = '';
          let country = '';

          for (let component of addressComponents) {
            if (component.types.includes("locality")) {
              city = component.long_name;
            }
            if (component.types.includes("administrative_area_level_1")) {
              state = component.long_name;
            }
            if (component.types.includes("country")) {
              country = component.long_name;
            }
          }

          cityField.value = city;
          stateField.value = state;
          countryField.value = country;

          clearError(pincodeField);
        } else {
          showError(pincodeField, 'Invalid PIN code or no results found.');
        }
      })
      .catch(error => {
        console.error("Error fetching address:", error);
        showError(pincodeField, 'Failed to fetch address details. Please enter them manually.');
      });
  }

  pincodeField.addEventListener('blur', getAddressFromPincode);

  function fetchAddresses() {
    fetch('fetch_addresses.php')
      .then(response => {
        if (!response.ok) {
          throw new Error(`Network response was not ok. Status: ${response.status}`);
        }
        return response.json();
      })
      .then(addresses => {
        const addressCardsContainer = document.querySelector('.address-cards');
        addressCardsContainer.innerHTML = '';
        addresses.forEach(address => {
          const addressCard = document.createElement('div');
          addressCard.classList.add('address-card');
          addressCard.dataset.addressId = address.caid;
          addressCard.innerHTML = `
            <div class="address-card-header">
              <h3 class="address-card-name">${address.first_name} ${address.last_name}</h3>
            </div>
            <div class="address-card-details">
              <p>${address.building_name}, ${address.area}</p>
              <p>${address.city}, ${address.state} ${address.pincode}</p>
              <p>Mobile: ${address.phone_no}</p>
            </div>
            <form method="POST">
              <input type="hidden" name="caid" value="${address.caid}">
              <button type="button" class="change-address-btn">Change Address</button>
            </form>
          `;
          addressCardsContainer.appendChild(addressCard);
        });
        // Add the "Add New Address" card after all addresses
        const addNewAddressCard = document.createElement('div');
        addNewAddressCard.classList.add('add-address-card');
        addNewAddressCard.id = 'add-address-card';
        addNewAddressCard.innerHTML = `
          <svg class="plus-icon" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg><br>
          <p>Add New Address</p>
        `;
        addressCardsContainer.appendChild(addNewAddressCard);
        // Re-attach the event listener to the new "Add New Address" card
        addNewAddressCard.addEventListener('click', () => openAddressModal());
      })
      .catch(error => {
        console.error('Error fetching addresses:', error);
      });
  }

  fetchAddresses();
});
document.addEventListener('DOMContentLoaded', function () {
  const proceedBtn = document.querySelector('.proceed-btn');

  // Select all address cards
  function checkAddressSelection() {
    const selectedAddressId = document.querySelector('.address-card.selected')?.dataset.addressId;
    
    if (selectedAddressId) {
      proceedBtn.disabled = false; // Enable the button if an address is selected
    } else {
      proceedBtn.disabled = true; // Disable the button if no address is selected
    }
  }

  // Event Listener for Selecting an Address
  // document.addEventListener('click', function (event) {
  //   if (event.target.closest('.address-card')) {
  //     document.querySelectorAll('.address-card').forEach(card => {
  //       card.classList.remove('selected'); // Remove previous selection
  //     });

  //     const selectedCard = event.target.closest('.address-card');
  //     selectedCard.classList.add('selected'); // Mark the clicked address as selected

  //     checkAddressSelection();
  //   }
  // });
  document.addEventListener("click", function (event) {
    if (event.target.closest(".address-card")) {
        document.querySelectorAll(".address-card").forEach(card => {
            card.classList.remove("selected"); // Remove previous selection
        });

        const selectedCard = event.target.closest(".address-card");
        selectedCard.classList.add("selected"); // Mark the clicked address as selected

        // Store the selected address ID in a hidden input field
        let addressId = selectedCard.getAttribute("data-address-id");
        document.getElementById("selected-address-id").value = addressId;

        checkAddressSelection();
    }
});

  // On Page Load, Ensure Proceed Button is Disabled
  checkAddressSelection();

  // Final Validation Before Proceeding
  
});

</script>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <style>
    /* Base styles */
    :root {
      --primary-gradient: linear-gradient(to right, #FF9500, #FF3B30);
      --wheel-blue: #4285F4;
      --wheel-red: #EA4335;
      --wheel-green: #34A853;
      --wheel-yellow: #FBBC05;
      --wheel-purple: #9C27B0;
      --wheel-orange: #FF9800;
      --wheel-light-blue: #03A9F4;
      --wheel-light-green: #8BC34A;
    }



    .subtitle {
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.2em;
      color: #FF6B00;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .title {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 1rem;
      background: linear-gradient(to right, #FF9500, #FF3B30);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      line-height: 1.2;
    }

    .description {
      color: #666;
      max-width: 500px;
      margin: 0 auto 2rem;
      font-size: 1.125rem;
      line-height: 1.5;
    }

    /* Floating button that slides from left */
    .floating-button-container {
      position: fixed;
      left: -180px;
      bottom: 4rem;
      display: flex;
      align-items: center;
      background: var(--primary-gradient);
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 0 50px 50px 0;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(255, 50, 50, 0.3);
      transition: left 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      z-index: 20;
      border: none;
	  height:55px;
	  
    }

    .floating-button-container:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(255, 50, 50, 0.4);
    }

    .floating-button-container.visible {
      left: 0;
    }

    .floating-button-container .material-symbols-rounded {
      font-size: 24px;
      margin-right: 8px;
    }

    .button-text {
      font-weight: 600;
      font-size: 1rem;
    }

    /* Wheel overlay */
    .wheel-overlay-container {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 50;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .wheel-overlay-container.active {
      opacity: 1;
      visibility: visible;
    }

    .wheel-container {
      width: 100%;
      max-width: 600px;
      padding: 1.5rem;
      position: relative;
      animation: scale-in 0.4s ease-out forwards;
    }

    .close-button-container {
      position: absolute;
      top: 0;
      right: 0;
      background: white;
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      z-index: 10;
      transition: transform 0.2s;
    }

    .close-button-container:hover {
      transform: scale(1.1);
    }

    .close-button-container .material-symbols-rounded {
      font-size: 20px;
      color: #FF3B30;
    }

    .wheel-wrapper {
      position: relative;
      width: 100%;
      max-width: 550px;
      aspect-ratio: 1/1;
      margin: 0 auto;
      border-radius: 50%;
      overflow: hidden;
      border: 10px solid white;
      box-shadow:
        0 0 0 2px rgba(0, 0, 0, 0.1),
        0 10px 20px rgba(0, 0, 0, 0.2);
    }

    #wheelCanvas {
      display: block;
      width: 100%;
      height: 100%;
      transition: transform 0.1s cubic-bezier(0.17, 0.67, 0.83, 0.67);
      border-radius: 50%;
    }

    .wheel-button-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 30%;
      height: 30%;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 50%;
      background: linear-gradient(145deg, #FF9800, #FF5722);
      color: white;
      font-size: 1.2rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      box-shadow:
        0 0 0 8px white,
        0 0px 15px 5px rgba(0, 0, 0, 0.3),
        inset 0 2px 8px rgba(255, 255, 255, 0.4),
        inset 0 -2px 8px rgba(0, 0, 0, 0.2);
      cursor: pointer;
      user-select: none;
      z-index: 10;
      transition: all 0.3s ease-out;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    .wheel-button-container::after {
      content: "";
      position: absolute;
      top: -18px;
      border: 10px solid transparent;
      border-bottom-color: white;
      border-top: none;
      filter: drop-shadow(0 -1px 2px rgba(0, 0, 0, 0.3));
    }

    .wheel-button-container:hover {
      transform: translate(-50%, -50%) scale(1.05);
      box-shadow:
        0 0 0 8px white,
        0 0px 20px 8px rgba(0, 0, 0, 0.2),
        inset 0 2px 8px rgba(255, 255, 255, 0.4),
        inset 0 -2px 8px rgba(0, 0, 0, 0.2);
    }

    .wheel-button-container:active {
      transform: translate(-50%, -50%) scale(0.98);
      box-shadow:
        0 0 0 8px white,
        0 0px 10px 2px rgba(0, 0, 0, 0.3),
        inset 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .wheel-footer {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.875rem;
      color: white;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }

    /* Celebration modal */
    .celebration-backdrop-container {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.75);
      backdrop-filter: blur(5px);
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
    }

    .celebration-backdrop-container.active {
      opacity: 1;
      visibility: visible;
    }

    .celebration-modal-container {
      background: white;
      border-radius: 24px;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 90%;
      width: 400px;
      text-align: center;
      box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.2),
        0 0 0 1px rgba(255, 255, 255, 0.1);
      transform: scale(0.95);
      opacity: 0;
      transition: transform 0.4s cubic-bezier(0.19, 1, 0.22, 1), opacity 0.4s ease-out;
      position: relative;
      overflow: hidden;
    }

    .celebration-backdrop-container.active .celebration-modal-container {
      transform: scale(1);
      opacity: 1;
    }

    .celebration-modal-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(to right, #FF9500, #FF3B30, #5AC8FA, #4CD964);
    }

    .modal-close-button-container {
      position: absolute;
      top: 15px;
      right: 15px;
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 8px;
      color: #888;
      border-radius: 50%;
      transition: all 0.2s ease;
      z-index: 5;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close-button-container:hover {
      background: rgba(0, 0, 0, 0.05);
      color: #333;
      transform: scale(1.1);
    }

    .prize-icon-container {
      background: linear-gradient(135deg, #FF9500, #FF3B30);
      width: 88px;
      height: 88px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      color: white;
      position: relative;
      box-shadow: 0 8px 16px rgba(255, 59, 48, 0.3);
      animation: pulse-scale 2s infinite;
    }

    .prize-icon-container .material-symbols-rounded {
      font-size: 38px;
    }

    .prize-icon-container::after {
      content: '';
      position: absolute;
      inset: -4px;
      border-radius: 50%;
      background: conic-gradient(
        from 0deg,
        #FF9500,
        #FF3B30,
        #5AC8FA,
        #4CD964,
        #FF9500
      );
      -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 1px), white calc(100% - 1px));
      mask: radial-gradient(farthest-side, transparent calc(100% - 1px), white calc(100% - 1px));
      animation: rotate 4s linear infinite;
    }

    .celebration-modal-container h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .prize-text {
      font-size: 1.125rem;
      color: #666;
      margin-bottom: 1rem;
    }

    .prize-highlight {
      background: linear-gradient(to right, #FF3B30, #FF9500);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      display: inline-block;
      padding: 0 5px;
      font-size: 2.5rem;
      font-weight: 800;
      margin-bottom: 1.5rem;
      transform: scale(1);
      animation: pulse-text 2s infinite;
      text-shadow: 0 5px 15px rgba(255, 59, 48, 0.2);
    }

    .code-label {
      font-size: 0.875rem;
      color: #888;
      margin-bottom: 0.5rem;
    }

    .prize-code-container {
      font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      padding: 15px 20px;
      background: #f7f7f7;
      border-radius: 12px;
      border: 1px solid #eeeeee;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 0.5rem 0 1.5rem;
      font-size: 1.25rem;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
      box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .prize-code-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(to bottom, #FF9500, #FF3B30);
    }

    .copy-button-container {
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 8px;
      color: #666;
      border-radius: 50%;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .copy-button-container:hover {
      background: rgba(0, 0, 0, 0.05);
      color: #333;
      transform: scale(1.1);
    }

    .continue-button-container {
      padding: 16px 36px;
      background: linear-gradient(to right, #FF3B30, #FF9500);
      color: white;
      border-radius: 30px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 6px 12px rgba(255, 59, 48, 0.3);
    }

    .continue-button-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        to right,
        transparent,
        rgba(255, 255, 255, 0.2),
        transparent
      );
      transition: left 0.7s ease;
    }

    .continue-button-container:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255, 59, 48, 0.4);
    }

    .continue-button-container:hover::before {
      left: 100%;
    }

    .continue-button-container:active {
      transform: translateY(0);
      box-shadow: 0 4px 8px rgba(255, 59, 48, 0.3);
    }

    /* Confetti element */
    .confetti-element {
      position: fixed;
      z-index: 100;
      pointer-events: none;
    }

    /* Animations */
    @keyframes fade-in {
      0% {
        opacity: 0;
        transform: translateY(10px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes scale-in {
      0% {
        opacity: 0;
        transform: scale(0.95);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes confetti-slow {
      0% {
        transform: translate3d(0, 0, 0) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translate3d(25px, 105vh, 0) rotate(360deg);
        opacity: 0;
      }
    }

    @keyframes confetti-medium {
      0% {
        transform: translate3d(0, 0, 0) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translate3d(-5px, 105vh, 0) rotate(240deg);
        opacity: 0;
      }
    }

    @keyframes confetti-fast {
      0% {
        transform: translate3d(0, 0, 0) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translate3d(5px, 105vh, 0) rotate(480deg);
        opacity: 0;
      }
    }

    @keyframes pulse-scale {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
    }

    @keyframes pulse-text {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.03);
      }
    }

    @keyframes float-up {
      0% {
        transform: translateY(0);
        opacity: 0;
      }
      10% {
        opacity: 1;
      }
      90% {
        opacity: 1;
      }
      100% {
        transform: translateY(-120vh);
        opacity: 0;
      }
    }

    @keyframes rotate {
      from {
        transform: rotate(0deg);
      }
      to {
        transform: rotate(360deg);
      }
    }

    /* Media Queries */
    @media (max-width: 768px) {
      .title {
        font-size: 2.25rem;
      }

      .prize-highlight {
        font-size: 2rem;
      }

      .celebration-modal-container {
        padding: 30px 20px;
      }
    }
  </style><?php


$user_id = $_SESSION['user_id'];

$offers_query = "SELECT id, label, discount_code FROM spin_wheel_offers WHERE status = 1";
$offers_result = mysqli_query($conn, $offers_query);

$offers = [];
while ($row = mysqli_fetch_assoc($offers_result)) {
    $offers[] = $row;
}

// Check if the user has spun the wheel today

?>

<body>
  <div class="app-container">
    <!-- Floating action button for spinner -->
    <div class="floating-button-container" id="openWheelButton" ">
      <span class="material-symbols-rounded">redeem</span>
      <span class="button-text" style="font-size:14px;">Spin & Win</span>
    </div>
    
  </div>

  <!-- Wheel overlay/modal -->
  <div class="wheel-overlay-container" id="wheelOverlay">
    <div class="wheel-container">
      <button class="close-button-container" id="closeWheelButton">
        <span class="material-symbols-rounded">close</span>
      </button>

      <div class="wheel-wrapper">
        <canvas id="wheelCanvas" width="550" height="550"></canvas>
        <div class="wheel-button-container" id="spinWheelButton">SPIN</div>
      </div>

      <div class="wheel-footer">
        <p style="font-size:12px;color:white;">One spin per customer. This coupan is available only one time.</p>
      </div>
    </div>
  </div>

  <!-- Congratulations modal -->
  <div class="celebration-backdrop-container" id="celebrationModal">
    <div class="celebration-modal-container">
      <button class="modal-close-button-container" id="closeCelebrationButton">
        <span class="material-symbols-rounded">close</span>
      </button>

      <div class="prize-icon-container">
        <span class="material-symbols-rounded">redeem</span>
      </div>

      <h2>Congratulations!</h2>

      <div class="prize-text">You've Won:</div>

      <h3 class="prize-highlight" id="prizeText"></h3>

      <div class="code-label">Use the code below at checkout</div>

      <div class="prize-code-container">
        <span id="discountCode"></span>
        <button id="copyCodeButton" class="copy-button-container">
          <span class="material-symbols-rounded">content_copy</span>
        </button>
      </div>

      <button id="continueShoppingButton" class="continue-button-container">
        Continue Shopping
      </button>
    </div>
  </div>

  <!-- Audio elements -->
  <audio id="spinSound" src="1.mp3"></audio>
  <audio id="celebrationSound" src="4.mp3" preload="auto"></audio>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const openWheelButton = document.getElementById('openWheelButton');
      const wheelOverlay = document.getElementById('wheelOverlay');
      const closeWheelButton = document.getElementById('closeWheelButton');
      const wheelCanvas = document.getElementById('wheelCanvas');
      const spinWheelButton = document.getElementById('spinWheelButton');
      const celebrationModal = document.getElementById('celebrationModal');
      const prizeText = document.getElementById('prizeText');
      const discountCode = document.getElementById('discountCode');
      const copyCodeButton = document.getElementById('copyCodeButton');
      const closeCelebrationButton = document.getElementById('closeCelebrationButton');
      const continueShoppingButton = document.getElementById('continueShoppingButton');
      const spinSound = document.getElementById('spinSound');
      const celebrationSound = document.getElementById('celebrationSound');

      // Constants
      const PI = Math.PI;
      const TAU = 2 * PI;
      const friction = 0.989; // Slightly adjusted for smoother spin

      // Predefined colors for the wheel sectors
      const colors = [
        "#FF5722", // Red
        "#FF9800", // Orange
        "#FFFF00", // Yellow
        "#4CAF50", // Green
        "#00BCD4", // Cyan
        "#673AB7", // Deep Purple
        "#3F51B5", // Indigo Blue
        "#9C27B0"  // Purple
      ];

      // Wheel sectors dynamically fetched from PHP
      const sectors = <?php echo json_encode($offers); ?>.map((offer, index) => ({
        color: colors[index % colors.length], // Cycle through colors
        text: "#FFFFFF",
        label: offer.label,
        discountCode: offer.discount_code,
        offerId: offer.id
      }));

      const arc = TAU / sectors.length;

      // Variables
      let ctx = wheelCanvas.getContext('2d');
      let radius = wheelCanvas.width / 2;
      let angle = 0; // Angle in radians
      let angularVelocity = 0; // Angular velocity
      let isSpinning = false;
      let animationFrame = null;
      let confettiElements = [];

      // Check if the user can spin
      function checkIfCanSpin(userId) {
        fetch('check_spin.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.canSpin) {
            displayWheel();
          } else {
            showNotification('You have already spin the wheel. One user can get only one spin');
          }
        })
        .catch(error => console.error('Error:', error));
      }

      // Show the floating button with a delay
      setTimeout(() => {
        openWheelButton.classList.add('visible');
      }, 1000);

      // Initialize wheel
      renderWheel();

      // Event listeners
      openWheelButton.addEventListener('click', () => checkIfCanSpin(<?php echo $user_id; ?>));
      closeWheelButton.addEventListener('click', hideWheel);
      spinWheelButton.addEventListener('click', startSpin);
      copyCodeButton.addEventListener('click', copyDiscount);
      closeCelebrationButton.addEventListener('click', hideCelebration);
      continueShoppingButton.addEventListener('click', hideCelebration);

      // Functions
      function renderWheel() {
        if (!ctx) return;

        // Clear canvas
        ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);

        // Draw outer white rim
        ctx.beginPath();
        ctx.arc(radius, radius, radius, 0, TAU);
        ctx.fillStyle = 'white';
        ctx.fill();

        // Draw slightly smaller circle for the actual wheel
        ctx.beginPath();
        ctx.arc(radius, radius, radius - 5, 0, TAU);
        ctx.fillStyle = '#111';
        ctx.fill();

        // Draw sectors
        sectors.forEach((sector, i) => {
          drawSector(sector, i);
        });

        // Draw center circle
        ctx.beginPath();
        ctx.arc(radius, radius, radius * 0.15, 0, TAU);
        ctx.fillStyle = 'white';
        ctx.fill();

        // Add an indicator line pointing to the top
        ctx.beginPath();
        ctx.lineWidth = 4;
        ctx.strokeStyle = 'white';
        ctx.moveTo(radius, 5);
        ctx.lineTo(radius, 15);
        ctx.stroke();
      }

      function drawSector(sector, i) {
        const angle = arc * i;

        ctx.save();

        // Draw sector background
        ctx.beginPath();
        ctx.fillStyle = sector.color;
        ctx.moveTo(radius, radius);
        ctx.arc(radius, radius, radius, angle, angle + arc);
        ctx.lineTo(radius, radius);
        ctx.fill();

        // Add glossy effect
        ctx.beginPath();
        const gradient = ctx.createRadialGradient(radius, radius, 0, radius, radius, radius);
        gradient.addColorStop(0, 'rgba(255, 255, 255, 0.3)');
        gradient.addColorStop(0.7, 'rgba(255, 255, 255, 0.1)');
        gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
        ctx.fillStyle = gradient;
        ctx.moveTo(radius, radius);
        ctx.arc(radius, radius, radius, angle, angle + arc);
        ctx.lineTo(radius, radius);
        ctx.fill();

        // Add sector border
        ctx.beginPath();
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 2;
        ctx.moveTo(radius, radius);
        ctx.arc(radius, radius, radius, angle, angle + arc);
        ctx.lineTo(radius, radius);
        ctx.stroke();

        // Add dots on the border
        const dotRadius = 4;
        const dotAngle = angle + arc / 2;
        const dotDistance = radius - 8;
        ctx.beginPath();
        ctx.fillStyle = 'white';
        ctx.arc(
          radius + Math.cos(dotAngle) * dotDistance,
          radius + Math.sin(dotAngle) * dotDistance,
          dotRadius,
          0,
          TAU
        );
        ctx.fill();

        // Draw sector text
        ctx.translate(radius, radius);
        ctx.rotate(angle + arc / 2);
        ctx.textAlign = "right";
        ctx.fillStyle = sector.text;
        ctx.font = "bold 32px 'SF Pro Display', -apple-system, sans-serif";
        ctx.shadowColor = 'rgba(0, 0, 0, 0.5)';
        ctx.shadowBlur = 4;
        ctx.shadowOffsetX = 1;
        ctx.shadowOffsetY = 1;
        ctx.fillText(sector.label, radius - 30, 10);
        ctx.shadowColor = 'transparent';

        ctx.restore();
      }

      function rotateWheel() {
        wheelCanvas.style.transform = `rotate(${angle - PI / 2}rad)`;

        if (!isSpinning) return;

        const sector = sectors[getSectorIndex()];

        // Update the spin button text and colors
        spinWheelButton.textContent = !angularVelocity ? "SPIN" : sector.label;
        spinWheelButton.style.background = !angularVelocity ? 'linear-gradient(145deg, #FF9800, #FF5722)' : sector.color;
        spinWheelButton.style.color = sector.text;
      }

      function animateFrame() {
        if (angularVelocity < 0.002 && isSpinning) {
          angularVelocity = 0;
          isSpinning = false;

          // Get the winning sector
          const winningSector = sectors[getSectorIndex()];

          // Update the celebration modal
          prizeText.textContent = winningSector.label;
          const code = `${winningSector.discountCode}${<?php echo $user_id; ?>}`;
          discountCode.textContent = code;

          // Log the spin
          fetch('log_spin.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `user_id=<?php echo $user_id; ?>&discount_code=${encodeURIComponent(code)}&offer_id=${winningSector.offerId}`
          })
          .then(response => response.json())
          .then(data => {
            if (data.status === "success") {
              // Show congratulations modal
              setTimeout(() => {
                showCelebration();
                if (spinSound) {
                  spinSound.pause();
                  spinSound.currentTime = 0;
                }
              }, 500);
            } else {
              showNotification('Failed to log spin. Please try again.');
            }
          })
          .catch(error => console.error('Error:', error));

          return;
        }

        // Apply friction to slow down the wheel
        angularVelocity *= friction;
        angle += angularVelocity;
        angle %= TAU; // Normalize angle

        rotateWheel();

        if (isSpinning) {
          animationFrame = requestAnimationFrame(animateFrame);
        }
      }

      function getSectorIndex() {
        return Math.floor(sectors.length - (angle / TAU) * sectors.length) % sectors.length;
      }

      function displayWheel() {
        wheelOverlay.classList.add('active');
        renderWheel();
      }

      function hideWheel() {
        wheelOverlay.classList.remove('active');

        // Stop spinning if in progress
        if (isSpinning) {
          isSpinning = false;
          angularVelocity = 0;
          if (animationFrame) {
            cancelAnimationFrame(animationFrame);
          }
          if (spinSound) {
            spinSound.pause();
            spinSound.currentTime = 0;
          }
        }
      }

      function startSpin() {
        if (angularVelocity > 0) return;  // Prevent spinning while already spinning

        // Set random angular velocity for realistic spinning effect
        const spinVelocity = 0.25 + Math.random() * 0.2; // Adjusted for smoother spin
        angularVelocity = spinVelocity;
        isSpinning = true;

        // Play spinning sound effect
        if (spinSound) {
          spinSound.currentTime = 0;
          spinSound.play().catch(e => console.log("Audio play failed:", e));
        }

        // Start the animation
        animationFrame = requestAnimationFrame(animateFrame);
      }

      function showCelebration() {
        celebrationModal.classList.add('active');

        // Play celebration sound
        if (celebrationSound) {
          celebrationSound.currentTime = 0;
          celebrationSound.play().catch(e => console.log("Audio play failed:", e));
        }

        // Create confetti
        createConfettiElements();
      }

      function hideCelebration() {
        celebrationModal.classList.remove('active');

        // Clean up confetti
        confettiElements.forEach(el => {
          if (el && el.parentNode) {
            el.parentNode.removeChild(el);
          }
        });
        confettiElements = [];

        if (celebrationSound) {
          celebrationSound.pause();
          celebrationSound.currentTime = 0;
        }

        // Reload the page
        setTimeout(() => {
          location.reload();
        }, 500);
      }

      function copyDiscount() {
        const code = discountCode.textContent;
        navigator.clipboard.writeText(code)
          .then(() => {
            // Show toast notification
            showNotification('Code copied to clipboard!');
            // Reload the page after copying the code
            setTimeout(() => {
              location.reload();
            }, 1000);
          })
          .catch(err => {
            console.error('Could not copy text: ', err);
          });
      }

      function showNotification(message) {
        // Create toast element
        const toast = document.createElement('div');
        toast.textContent = message;
        toast.style.position = 'fixed';
        toast.style.bottom = '20px';
        toast.style.left = '50%';
        toast.style.transform = 'translateX(-50%)';
        toast.style.background = 'rgba(0, 0, 0, 0.8)';
        toast.style.color = 'white';
        toast.style.padding = '10px 20px';
        toast.style.borderRadius = '20px';
        toast.style.zIndex = '1000';
        toast.style.transition = 'opacity 0.3s ease';

        document.body.appendChild(toast);

        // Remove after 3 seconds
        setTimeout(() => {
          toast.style.opacity = '0';
          setTimeout(() => {
            document.body.removeChild(toast);
          }, 300);
        }, 3000);
      }

      function createConfettiElements() {
        const colors = [
          '#FF9800', // Orange
          '#EA4335', // Red
          '#FBBC05', // Yellow
          '#34A853', // Green
          '#4285F4', // Blue
          '#9C27B0', // Purple
          '#FF5722', // Deep Orange
          '#00BCD4', // Cyan
        ];

        const shapes = ['circle', 'square', 'triangle'];

        // Create confetti pieces
        for (let i = 0; i < 150; i++) {
          const confetti = document.createElement('div');
          confetti.className = 'confetti-element';

          const x = Math.random() * 100; // Random position (percentage of screen width)
          const y = -20 - Math.random() * 80; // Start above the screen
          const color = colors[Math.floor(Math.random() * colors.length)];
          const size = 5 + Math.random() * 15;
          const shape = shapes[Math.floor(Math.random() * shapes.length)];
          const animationDelay = Math.random() * 1;
          const animationDuration = 1 + Math.random() * 3;
          const rotation = Math.random() * 360;

          confetti.style.left = `${x}vw`;
          confetti.style.top = `${y}px`;
          confetti.style.animationDelay = `${animationDelay}s`;

          // Set animation
          const animationType = ['slow', 'medium', 'fast'][Math.floor(Math.random() * 3)];
          confetti.style.animation = `confetti-${animationType} ${animationDuration}s ease-in-out forwards`;

          // Create shape element
          const shapeElement = document.createElement('div');

          if (shape === 'circle') {
            shapeElement.style.width = `${size}px`;
            shapeElement.style.height = `${size}px`;
            shapeElement.style.backgroundColor = color;
            shapeElement.style.borderRadius = '50%';
          } else if (shape === 'square') {
            shapeElement.style.width = `${size}px`;
            shapeElement.style.height = `${size}px`;
            shapeElement.style.backgroundColor = color;
          } else if (shape === 'triangle') {
            shapeElement.style.width = '0';
            shapeElement.style.height = '0';
            shapeElement.style.borderLeft = `${size/2}px solid transparent`;
            shapeElement.style.borderRight = `${size/2}px solid transparent`;
            shapeElement.style.borderBottom = `${size}px solid ${color}`;
          }

          shapeElement.style.transform = `rotate(${rotation}deg)`;
          confetti.appendChild(shapeElement);
          document.body.appendChild(confetti);
          confettiElements.push(confetti);
        }

        // Add floating emojis
        const emojis = ['🎉', '🎊', '🎁', '💰', '🏆', '💸', '🤑'];

        for (let i = 0; i < 15; i++) {
          const emoji = emojis[Math.floor(Math.random() * emojis.length)];
          const delay = Math.random() * 5;
          const duration = 3 + Math.random() * 7;
          const size = 24 + Math.random() * 36;
          const xPos = 10 + Math.random() * 80;

          const emojiElement = document.createElement('div');
          emojiElement.textContent = emoji;
          emojiElement.style.position = 'fixed';
          emojiElement.style.fontSize = `${size}px`;
          emojiElement.style.left = `${xPos}%`;
          emojiElement.style.bottom = '-20px';
          emojiElement.style.opacity = '0';
          emojiElement.style.animation = `float-up ${duration}s ease-in-out ${delay}s infinite`;
          emojiElement.style.zIndex = '101';
          emojiElement.style.pointerEvents = 'none';

          document.body.appendChild(emojiElement);
          confettiElements.push(emojiElement);
        }
      }
    });
  </script>

</body>
</html>

<?php
	include 'footer.php';
?>
