<?php
include 'header.php';
include 'conn.php';

$compareProducts = $_SESSION['compare'] ?? [];
// Fetch product details from the database
if (!empty($compareProducts)) {
    $compareProducts = array_filter($compareProducts, 'is_numeric');
    if (!empty($compareProducts)) {
        $ids = implode(",", array_map('intval', $compareProducts));
        $query = "SELECT p.*,
                         c.name AS category_name,
                         c.cat_id AS cat_id,
                         sc.name AS subcategory_name,
                         b.bname AS brand_name,
                         a.name AS admin_name
                  FROM product_tbl p
                  JOIN sub_category sc ON p.subcat_id = sc.subcat_id
                  JOIN category c ON sc.cat_id = c.cat_id
                  LEFT JOIN brand_tbl b ON p.brand_id = b.brand_id
                  LEFT JOIN admin_tbl a ON p.admin_id = a.admin_id
                  WHERE p.pid IN ($ids)";

        $result = mysqli_query($conn, $query);
        if (!$result) {
            die("Query failed: " . mysqli_error($conn));
        }
        $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>

  <style>
 :root {
  --background: #ffffff;
  --foreground: #000000; /* Changed to black */
  --card: #ffffff;
  --card-foreground: #000000; /* Changed to black */
  --primary: black;
  --primary-foreground: #ffffff;
  --secondary: #f5f5f5;
  --secondary-foreground: #171717;
  --muted: #f5f5f5;
  --muted-foreground: #737373;
  --accent: #f9f0ff;
  --accent-foreground: #171717;
  --destructive: #ef4444;
  --destructive-foreground: #fafafa;
  --border: #e5e5e5;
  --input: #e5e5e5;
  --ring: #0a0a0a;
  --radius: 0.75rem;
}

a {
  color: inherit;
  text-decoration: none;
}

ul {
  list-style: none;
}

button {
  cursor: pointer;
}

/* Main Content */
main {
  min-height: 100vh;
  background-color: #ffffff; /* Changed to white */
  padding: 2rem 0;
}

.comparison-section {
  padding: 1rem 0 3rem;
}

.section-heading {
  text-align: center;
  margin-bottom: 2rem;
}

.tag-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.375rem 1rem;
  background-color: var(--accent);
  border-radius: 999px;
  font-size: 2.75rem;
  font-weight: 500;
  color: var(--primary);
  margin-bottom: 1rem;
}

.section-heading h1 {
  font-size: 2.875rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: #000000; /* Changed to black */
}

.section-heading p {
  color: var(--muted-foreground);
  max-width: 36rem;
  margin: 0 auto;
}

/* Product Grid */
.product-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 2.5rem;
  margin-bottom: 2.5rem;
  max-width: 70rem;
  margin-left: auto;
  margin-right: auto;
}

/* Product Card */
.product-card {
  
  background-color: var(--card);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  transition: all 0.3s ease-in-out;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.product-card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.btn-remove {
  position: absolute;
  top: 0.5rem;
  right: 0.5rem;
  width: 2rem;
  height: 2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 9999px;
  background-color: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(4px);
  color: #4b5563;
  border: none;
  z-index: 10;
  transition: color 0.2s;
  font-size: 2.25rem;
}

.btn-remove:hover {
  color: var(--destructive);
}

.product-image-container {
  position: relative;
  width: 200%;
  background-color: var(--secondary);
  
}

.product-image {
  width: 200%; /* Changed width to 200px */
  height: auto;
  object-fit: cover;
  transition: transform 0.5s ease-out;
}

.product-card:hover .product-image {
  transform: scale(1.05);
}

.product-details {
  padding: 1rem;
}

.product-title {
  font-size: 3.125rem;
  font-weight: 500;
  color: var(--foreground);
  margin-bottom: 0.25rem;
}

.price-container {
  display: flex;
  align-items: center;
}

.price {
  font-size: 2.25rem;
  font-weight: 600;
  color: var(--primary);
}

/* Compare Table */
.compare-table-container {
  background-color: var(--card);
  border-radius: var(--radius);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  max-width: 42rem;
  margin: 0 auto;
}

.compare-table {
  width: 100%;
  border-collapse: collapse;
}

.compare-table th,
.compare-table td {
  padding: 1rem 1.5rem;
  text-align: left;
  border-bottom: 1px solid var(--border);
}

.compare-table tr:hover {
  background-color: rgba(0, 0, 0, 0.02);
}

.compare-table tr:last-child td {
  border-bottom: none;
}

.compare-table th {
  background-color: var(--accent);
  color: var(--primary);
  font-weight: 500;
  position: sticky;
  left: 0;
  width: 30%;
}

.description {
  color: var(--foreground);
  max-height: 5em; /* Limit to 5 lines */
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 5;
  -webkit-box-orient: vertical;
  transition: all 0.3s;
}

.description:hover {
  -webkit-line-clamp: unset;
  max-height: none;
}

.btn-primary {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  background-color: var(--primary);
  color: var(--primary-foreground);
  font-size: 2.875rem;
  font-weight: 500;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius);
  border: none;
  transition: background-color 0.2s, transform 0.1s;
  width: 100%;
}

.btn-primary:hover {
  background-color: var(--primary);
  opacity: 0.9;
}

.btn-primary:active {
  transform: scale(0.98);
}

.btn-primary.disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Empty state */
.empty-comparison {
  text-align: center;
  padding: 4rem 2rem;
}

.empty-message {
  font-size: 2.5rem;
  font-weight: 500;
  color: #9ca3af;
  margin-bottom: 1rem;
}

.empty-description {
  color: #6b7280;
  max-width: 24rem;
  margin: 0 auto;
}

/* Toast Notification */
.toast-notification {
  position: fixed;
  bottom: 1.5rem;
  left: 50%;
  transform: translateX(-50%);
  min-width: 320px;
  background-color: var(--primary);
  color: var(--primary-foreground);
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  z-index: 50;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: slide-in-bottom 0.3s ease forwards;
  opacity: 0;
  visibility: hidden;
}

.toast-notification.visible {
  opacity: 1;
  visibility: visible;
}

.progress-bar {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 2px;
  background-color: rgba(255, 255, 255, 0.3);
  animation: progress 3s linear forwards;
}

/* Responsive */
@media (max-width: 768px) {
  .product-grid {
    grid-template-columns: 1fr;
  }

  .compare-table th,
  .compare-table td {
    padding: 0.75rem 1rem;
  }
}

/* Animations */
@keyframes slide-in-bottom {
  from {
    transform: translate(-50%, 100%);
    opacity: 0;
  }
  to {
    transform: translate(-50%, 0);
    opacity: 1;
  }
}

@keyframes progress {
  from {
    width: 100%;
  }
  to {
    width: 0%;
  }
}

/* Footer Alert */
.footer-alert {
  background-color: #4CAF50;;
  color: white;
  padding: 12px;
  position: fixed;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 350px;
  max-width: 500px;
  z-index: 9999;
  font-size: 16px;
  opacity: 1;
  transition: opacity 0.5s ease-in-out;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.progress-bar {
  height: 4px;
  background-color: white;
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  animation: progress 2s linear forwards;
}

@keyframes progress {
  from { width: 100%; }
  to { width: 0%; }
}

.footer-alert.fade-out {
  opacity: 0;
}

.add-to-cart {
  background-color: black;
  color: white;
  font-size: 14px;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-bottom: 10px;
  transition: background-color 0.3s;
}

.add-to-cart:hover {
  background-color: #333;
}


.compare__section--inner {
  display: flex;
  justify-content: center;
  align-items: center;
}
/* Enlarged Product Card */
.product-card {
  width: 100%;
  max-width: 400px; /* Adjust as needed */
  padding: 1.5rem;
  background-color: var(--card);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  transition: all 0.3s ease-in-out;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.product-image-container {
  width: 100%;
  height: 300px; /* Increased height */
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: var(--secondary);
  overflow: hidden;
  border-radius: var(--radius);
}

.product-image {
  max-width: 250%;
  height: 250%;
  object-fit: contain;
  transition: transform 0.3s ease-out;
}

.product-card:hover .product-image {
  transform: scale(1.08);
}

/* Bigger Text */
.product-title {
  font-size: 2.5rem;
  font-weight: bold;
}

.price {
  font-size: 2.4rem;
  font-weight: 700;
}

/* Add Horizontal & Vertical Lines */
.compare-table th,
.compare-table td {
  padding: 1.2rem 1.5rem;
  text-align: center;
  border-bottom: 2px solid var(--border); /* Horizontal lines */
  border-right: 2px solid var(--border); /* Vertical lines */
}

/* Make Last Column Borderless */
.compare-table tr td:last-child,
.compare-table tr th:last-child {
  border-right: none;
}

.description-container {
  position: relative;
  max-width: 400px; /* Adjust as needed */
  overflow: hidden;
}

.description {
  color: var(--foreground);
  max-height: 5em; /* Approx. 5 lines */
  overflow: hidden;
  transition: max-height 0.3s ease-in-out;
}

.description-container:hover .description {
  max-height: 1000px; /* Large enough to reveal full content */
}

.description.expanded {
  -webkit-line-clamp: unset;
  max-height: none;
}



  </style>
</head>
<body>
  <div class="app-container">
    <!-- Main Content -->
    <main>
      <section class="comparison-section">
        <div class="container">
          <div class="section-heading">
            
            <h1>Compare Products</h1>
          </div>

          <div class="product-grid" id="productGrid">
                    <?php
                    if (!empty($products)) {
                        foreach ($products as $product) {
                            // Fetch ratings and reviews for the product
                            $pid = $product['pid'];
                            $rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM rating_tbl WHERE pid = '$pid'";
                            $rating_result = mysqli_query($conn, $rating_query);
                            $rating_data = mysqli_fetch_assoc($rating_result);

                            // Set default values if no reviews exist
                            $avg_rating = $rating_data['avg_rating'] ?? 0;
                            $total_reviews = $rating_data['total_reviews'] ?? 0;

                            // Calculate the number of full and half stars
                            $full_stars = floor($avg_rating);
                            $half_star = ($avg_rating - $full_stars) >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - ($full_stars + $half_star);

                            echo "
								<div class='product-card' data-product-id='{$product['pid']}'>
									<button class='btn-remove' onclick='removeProduct({$product['pid']})'>×</button>
									<div class='product-image-container'>
										<a href='product_details.php?pid={$product['pid']}'><img src='{$laravelBaseUrl}{$product['image']}' alt='{$product['pname']}' class='product-image' style='height: 395px;'></a>
		</div>
									<div class='product-details'>
										<h3 class='product-title' style='font-size: 2.05rem;'>{$product['pname']}</h3>
									</div>
								</div>
							";


                        }
                    }
                    ?>
                </div>

                <div class="compare-table-container" id="compareTableContainer" style="max-width: 100rem;">
                    <!-- Compare table will be inserted here by JavaScript -->
                    <?php
                    if (!empty($products)) {
                        echo "
                            <table class='compare-table'>
                                <tbody>
                                    <tr>
                                        <th>Price</th>
                                        " . implode('', array_map(function($product) {
                                            return "<td><div class='price'>₹{$product['price']}</div></td>";
                                        }, $products)) . "
                                    </tr>
                                    <tr>
                                        <th>Rating</th>
                                        " . implode('', array_map(function($product) use ($conn) {
                                            $pid = $product['pid'];
                                            $rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM rating_tbl WHERE pid = '$pid'";
                                            $rating_result = mysqli_query($conn, $rating_query);
                                            $rating_data = mysqli_fetch_assoc($rating_result);

                                            $avg_rating = $rating_data['avg_rating'] ?? 0;
                                            $total_reviews = $rating_data['total_reviews'] ?? 0;

                                            $full_stars = floor($avg_rating);
                                            $half_star = ($avg_rating - $full_stars) >= 0.5 ? 1 : 0;
                                            $empty_stars = 5 - ($full_stars + $half_star);

                                            $stars_html = '';
                                            for ($i = 0; $i < $full_stars; $i++) {
                                                $stars_html .= '<i class="fas fa-star"></i>';
                                            }
                                            if ($half_star) {
                                                $stars_html .= '<i class="fas fa-star-half-alt"></i>';
                                            }
                                            for ($i = 0; $i < $empty_stars; $i++) {
                                                $stars_html .= '<i class="far fa-star"></i>';
                                            }

                                            return "<td><div class='product-rating'><span class='stars'>{$stars_html}</span><span class='total-reviews'>({$total_reviews} reviews)</span></div></td>";
                                        }, $products)) . "
                                    </tr>
									
									 <tr>
                                        <th>Brand</th>
                                        " . implode('', array_map(function($product) {
                                            return "<td>" . (!empty($product['admin_name']) ? $product['admin_name'] : (!empty($product['brand_name']) ? $product['brand_name'] : "N/A")) . "</td>";
                                        }, $products)) . "
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        " . implode('', array_map(function($product) {
                                            return "<td>{$product['category_name']}</td>";
                                        }, $products)) . "
                                    </tr>
                                    <tr>
                                        <th>Subcategory</th>
                                        " . implode('', array_map(function($product) {
                                            return "<td>{$product['subcategory_name']}</td>";
                                        }, $products)) . "
                                    </tr>
									
                                    <tr>
                                        <th>Description</th>
                                        <div class='description-container'>
                                        " . implode('', array_map(function($product) {
                                            return "<td><p class='description'>{$product['description']}</p></td>";
                                        }, $products)) . "
                                        </div>
                                    </tr>
                                    
									 <tr>
                                <th>Actions</th>
                                " . implode('', array_map(function($product) {
                                    return "
                                        <td>
                                            <form action='cart_action.php' method='post'>
                                                <input type='hidden' name='hiddenid' value='{$product['pid']}'>
                                                <button class='add-to-cart' name='btn' id='add' type='submit'>Add to Cart <i class='fas fa-shopping-cart'></i></button>
                                            </form>
                                        </td>
                                    ";
                                }, $products)) . "
                            </tr>
                                </tbody>
                            </table>
                        ";
                    } else {
                        echo "
                            <div class='empty-comparison'>
                                <div class='empty-message'>No products to compare</div>
                                <p class='empty-description'>Add products to compare their features and make a better purchasing decision.</p>
                            </div>
                        ";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <span id="toastMessage"></span>
        <div class="progress-bar"></div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const descriptions = document.querySelectorAll(".description");

    descriptions.forEach(desc => {
        desc.addEventListener("mouseenter", () => {
            desc.classList.add("expanded");
        });

        desc.addEventListener("mouseleave", () => {
            desc.classList.remove("expanded");
        });
    });
});

function removeProduct(id) {
    $.post("compare_action.php", { action: "remove", product_id: id }, function (response) {
        let data = JSON.parse(response);
        if (data.success) {
            showFooterAlert("Please wait, Product removed from comparison", false);
            setTimeout(() => {
                location.reload();
            }, 2000);
        }
    });
}

function showNotification(message) {
    const toast = document.getElementById('toastNotification');
    const toastMessage = document.getElementById('toastMessage');

    toastMessage.textContent = message;
    toast.classList.add('visible');

    // Hide notification after 3 seconds
    setTimeout(() => {
        toast.classList.remove('visible');
    }, 3000);
}

// Function to Show Footer Alert with Progress Bar
function showFooterAlert(message, success = true) {
    $(".footer-alert").remove(); // Remove existing alerts

    const footerAlert = document.createElement("div");
    footerAlert.classList.add("footer-alert");
    footerAlert.style.backgroundColor = success ? "#4CAF50" : "#4CAF50"; // Green for success, Red for error
    footerAlert.innerHTML = `<span>${message}</span>`;

    const progressBar = document.createElement("div");
    progressBar.classList.add("progress-bar");
    footerAlert.appendChild(progressBar);

    document.body.appendChild(footerAlert);

    setTimeout(() => {
        footerAlert.classList.add("fade-out");
        setTimeout(() => {
            footerAlert.remove();
        }, 500);
    }, 2000);
}
</script>
<?php
include 'footer.php';
?>
</html>