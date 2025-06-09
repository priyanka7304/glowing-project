<?php
include 'header.php';

// Pagination logic
$limit = 12; // Number of products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch total number of products based on filters
$filterConditions = "";
$search = isset($_GET['search']) ? $_GET['search'] : '';
$max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 10000;
$subcategoryFilter = "";
$subcategoryIds = "";

// Define $searchData based on the search query
$searchData = !empty($search) ? "AND p.pname LIKE '%$search%'" : "";

if (!empty($_POST['subcategories'])) {
    parse_str($_POST['subcategories'], $subcategory);
    if (!empty($subcategory['subcategory'])) {
        $subcategoryIds = implode("','", $subcategory['subcategory']);
        $subcategoryFilter = "AND p.subcat_id IN ('$subcategoryIds')";
    }
}

if (!empty($subcategoryFilter)) {
    $filterConditions .= " $subcategoryFilter";
}

$filterConditions .= " AND p.price BETWEEN 100 AND $max_price";

$total_query = "SELECT COUNT(*) as total FROM product_tbl p
                JOIN sub_category sc ON p.subcat_id = sc.subcat_id
                JOIN category c ON sc.cat_id = c.cat_id
                WHERE p.status='Approved'
                AND sc.status='Approved'
                AND c.status='Approved'
				AND p.total_qty > 0  
                AND p.admin_id='1'
                $filterConditions
                $searchData";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

// Fetch products for the current page
if(isset($_GET['subcat_id'])) {
    $subcat = $_GET['subcat_id'];
    $query = "SELECT p.*, c.name AS category_name, sc.name AS subcategory_name
              FROM product_tbl p
              JOIN sub_category sc ON p.subcat_id = sc.subcat_id
              JOIN category c ON sc.cat_id = c.cat_id
              WHERE p.status = 'Approved' 
              AND sc.status = 'Approved'
              AND c.status = 'Approved'
			  AND p.total_qty > 0  
              AND p.admin_id = 1
              AND p.subcat_id = $subcat
              $filterConditions
              $searchData
              LIMIT $limit OFFSET $offset";
} else {
    $query = "SELECT p.*, c.name AS category_name, sc.name AS subcategory_name
              FROM product_tbl p
              JOIN sub_category sc ON p.subcat_id = sc.subcat_id
              JOIN category c ON sc.cat_id = c.cat_id
              WHERE p.status = 'Approved' 
              AND sc.status = 'Approved'
              AND c.status = 'Approved'
			  AND p.total_qty > 0  
              AND p.admin_id = 1
              $filterConditions
              $searchData
              LIMIT $limit OFFSET $offset";
}

$data = mysqli_query($conn, $query);

if (!$data) {
    die("Query failed: " . mysqli_error($conn));
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Fetch wishlist items if the user is logged in
$wishlist_items = [];
if ($user_id) {
    $wishlist_query = "SELECT pid FROM wishlist_tbl WHERE cid = '$user_id'";
    $wishlist_result = mysqli_query($conn, $wishlist_query);
    while ($row = mysqli_fetch_assoc($wishlist_result)) {
        $wishlist_items[] = $row['pid']; // Store all wishlist product IDs
    }
}

// Fetch shades for each product
$shades = [];
$shade_query = "SELECT * FROM color_tbl";
$shade_result = mysqli_query($conn, $shade_query);
while ($row = mysqli_fetch_assoc($shade_result)) {
    $shades[$row['pid']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Styles */
        .wrapper {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .sidebar {
            flex: 0 0 250px; /* Fixed width for the sidebar */
        }

        .product-container {
            flex: 1; /* Take remaining space */
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 products per row */
            gap: 20px;
        }

        .add-to-cart {
            display: none; /* Initially hidden */
            background-color: #000;
            color: #fff;
            font-size: 14px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 2px;
            width: 100%;
            transition: background-color 0.3s;
        }

        /* Range Slider Fix */
        input[type=range] {
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 100%;
            background-color: transparent;
            position: relative;
            z-index: 2;
            margin: 10px 0;
            left: -2px;
        }

        input[type=range]:focus {
            outline: none;
        }

        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 15px;
            height: 15px;
            background: black;
            cursor: pointer;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
        }

        .range-slider {
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, black 20%, #ddd 20%);
            border-radius: 5px;
            outline: none;
        }

        .range-value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
            text-align: center;
        }

        .select-shade-btn:hover {
            background-color: #333;
        }

        /* Shade Modal Styles */
      
        .shade-selector-modal.active {
            display: flex; /* Show modal */
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            padding: 20px;
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: bold;
        }

        .close-button {
            background-color: transparent;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }

        .shade-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .shade-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .shade-circle.selected {
            border-color: #000;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-actions button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .view-button {
            background-color: #fff;
            border: 1px solid #000;
        }

        .add-cart-button {
            background-color: #000;
            color: #fff;
        }

        .add-cart-button:hover {
            background-color: #333;
        }

        .product-card {
            position: relative;
            transition: transform 0.3s;
        }

        .product-card:hover .select-shade-btn {
            opacity: 1;
            visibility: visible;
        }

        .select-shade-btn {
            width: 100%;
            padding: 10px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s;
            display: none; /* Hide by default */
        }

        .product-card:hover .select-shade-btn {
            display: block; /* Show on hover */
        }

        .select-shade-btn:hover {
            background-color: #333;
        }
		/* Shade Modal Styles */
        .shade-selector-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;  /* Instead of pointer-events: none */
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.shade-selector-modal.active {
    opacity: 1;
    visibility: visible;  /* Make it interactable */
}


        .modal-content {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            padding: 20px;
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: bold;
        }

        .close-button {
            background-color: transparent;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }

        .shade-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .shade-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .shade-circle.selected {
            border-color: #000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            transform: scale(1.1);
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
.product-card:hover .select-shade-btn {
    display: block; /* Show on hover */
}

    </style>
</head>
<body>
    <main class="main__content_wrapper">
        <div class="breadcrumb__section breadcrumb__bg section-special bg-fixed section offer" style="background-image: url(./assets/img/index-01.jpg);">
            <div class="container">
                <div class="row row-cols-1">
                    <div class="col">
                        <div class="breadcrumb__content text-center">
                            <br><br><br><br>
                            <ul class="breadcrumb__content--menu d-flex justify-content-center" style="color:white">
                                <li class="breadcrumb__content--menu__items"><a href="index.php" style="color:white"><h2>Home</h2></a></li>
                                <li class="breadcrumb__content--menu__items"><span><h2>Shop</h2></span></li>
                            </ul>
                            <br><br><br><br><br>
                            <br><br><br><br><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form id="filterForm" action="" method="post">
            <div class="wrapper">
                <aside class="sidebar">
                    <div class="filter-group">
                        <h2 class="sidebar-title1">
                            Filter
                            <img src="./assets/img/f2.png" class="filter-image" alt="Filter Image">
                        </h2>
                        <?php
                        $query1 = "SELECT c.cat_id, c.name AS category_name, sc.subcat_id, sc.name AS subcategory_name
                              FROM category c
                              JOIN sub_category sc ON c.cat_id = sc.cat_id
                              WHERE c.status = 'Approved' AND sc.status = 'Approved'";

                        $result = mysqli_query($conn, $query1);

                        $categories = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $categories[$row['cat_id']]['name'] = $row['category_name'];
                            $categories[$row['cat_id']]['subcategories'][] = [
                                'id' => $row['subcat_id'],
                                'name' => $row['subcategory_name']
                            ];
                        }
                        ?>
                        <h2 class="sidebar-title">Product Categories</h2>
                        <div class="filter-group">
                            <?php foreach ($categories as $cat_id => $category): ?>
                                <div class="filter-toggle" onclick="toggleFilter('category-<?php echo $cat_id; ?>')">
                                    <span><?php echo htmlspecialchars($category['name']); ?></span>
                                    <span id="category-<?php echo $cat_id; ?>-icon" class="toggle-indicator">+</span>
                                </div>
                                <div id="category-<?php echo $cat_id; ?>" class="filter-options">
                                    <?php foreach ($category['subcategories'] as $subcat): ?>
                                        <label class="checkbox-group">
                                            <input type="checkbox" class="subcategory" name="subcategory[]" value="<?php echo $subcat['id']; ?>">
                                            <?php echo htmlspecialchars($subcat['name']); ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <h2 class="sidebar-title">Filter by Price</h2>
                        <input type="range" class="range-slider" min="100" max="10000" step="10" value="2000" oninput="updateRange(this.value)">
                        <div class="range-value">Price: ₹100 — ₹2000</div>
                    </div>
                </aside>
                <div class="product-container" id="productContainer">
                    <?php if ($total_products > 0): ?>
					<?php while ($row = mysqli_fetch_array($data)) {
						$isWishlisted = in_array($row['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
						$extraImages = json_decode($row['extra_images']);
						$productShades = $shades[$row['pid']] ?? [];
						$mainImage = $laravelBaseUrl . $row['image'];
						$hoverImage = (!empty($extraImages) && !empty($extraImages[0])) ? $laravelBaseUrl . $extraImages[0] : $mainImage;
						?>
						<div class="product-card">
							<a href="product_details.php?pid=<?php echo $row['pid']; ?>" target="new">
								<div class="product-image">
									<img src="<?php echo $mainImage; ?>" alt="Product">
									<img src="<?php echo $hoverImage; ?>" alt="Product Hover Image">
								</div>
							</a>

                                <div class="hover-icons">
                                    <i class="fas fa-search quickview-search-btn" data-id="<?php echo $row['pid']; ?>" onclick="openModal(<?php echo $row['pid']; ?>)"></i>
                                    <i class="fas fa-random compare-btn" data-id="<?php echo $row['pid']; ?>"></i>
                                    <i class="wishlist-icon <?php echo $isWishlisted; ?>" data-id="<?php echo $row['pid']; ?>" style="<?php echo ($isWishlisted == 'fas fa-heart') ? 'color:red;' : ''; ?>"></i>
                                </div>
                                <div class="product-info">
                                    <?php if (!empty($productShades)) { ?>
                                        <button class="select-shade-btn" data-product-id="<?php echo $row['pid']; ?>" onclick="openShadeModal(<?php echo $row['pid']; ?>, event)">Select Shade &nbsp;&nbsp;<i class="fa fa-circle" style="font-size:12px;color:white"></i></button>
                                    <?php } else { ?>
                                        <form action="cart_action.php" method="post">
                                            <input type="hidden" name="hiddenid" value="<?php echo $row['pid']; ?>">
                                            <button class="add-to-cart" name="btn" id="add" type="submit">Add to Cart <i class="fas fa-shopping-cart"></i></button>
                                        </form>
                                    <?php } ?>
                                    <a href="product_details.php?pid=<?php echo $row['pid']; ?>" target="new">
                                        <p class="product-name"><?php echo $row['pname']; ?></p>
                                        <p class="product-category"><?php echo $row['category_name']; ?></p>
                                    </a>
                                    <?php
                                    // Fetch ratings and reviews
                                    $pid = $row['pid'];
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
                                    ?>
                                    <div class="product-rating">
                                        <span class="stars" style="font-size:12px; color:#FFD700;">
                                            <?php
                                            // Print full stars
                                            for ($i = 0; $i < $full_stars; $i++) {
                                                echo '<i class="fas fa-star"></i>';
                                            }
                                            // Print half star if needed
                                            if ($half_star) {
                                                echo '<i class="fas fa-star-half-alt"></i>';
                                            }
                                            // Print empty stars
                                            for ($i = 0; $i < $empty_stars; $i++) {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="product-price">
                                        <span class="price"><i class="fa fa-inr" aria-hidden="true" style="font-size:11px"></i><?php echo $row['price']; ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php else: ?>
                        <p style="margin-top: 146px; font-size: 30px; margin-left: 29px;">No products found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Shade Selector Modal -->
        <div id="shadeSelector" class="shade-selector-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modalTitle">Select Shade</h3>
                    <button class="close-button" onclick="closeShadeModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="shadeGrid" class="shade-grid">
                    <!-- Shade circles will be dynamically added here -->
                </div>
                <div class="modal-footer">
                    <div class="shade-info">
                        <div>
                            Shade: <span id="selectedShadeName">Select a shade</span>
                        </div>
                    </div>
                    <div class="modal-actions">
                        <button class="add-cart-button" onclick="addToCartWithShade()">ADD TO CART</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div id="paginationContainer">
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php } ?>
                </div>
            <?php endif; ?>
        </div>

        <br><br>
    </main>

    <script>
        function toggleFilter(id) {
            console.log("toggleFilter called with id:", id); // Debugging

            let element = document.getElementById(id);
            let icon = document.getElementById(id + "-icon");

            if (!element || !icon) {
                console.error("Element or icon not found for id:", id);
                return;
            }

            if (element.style.display === "block") {
                element.style.display = "none";
                icon.textContent = "+";
            } else {
                element.style.display = "block";
                icon.textContent = "-";
            }
        }

        $(document).ready(function () {
            // Prevent form submission
            $('#filterForm').on('submit', function (event) {
                event.preventDefault(); // Prevent the form from submitting
                applyFilters(); // Apply filters via AJAX
            });

            // Handle checkbox changes
            $('.subcategory').on('change', function () {
                applyFilters(); // Apply filters when checkboxes are changed
            });

            // Handle range slider changes
            $('.range-slider').on('input', function () {
                updateRange(this.value); // Update the range value display
                applyFilters(); // Apply filters when the range slider is changed
            });

            // Function to apply filters via AJAX
            function applyFilters() {
                var sc = $('.subcategory:checked').serialize();
                var maxPrice = $('.range-slider').val();

                $.ajax({
                    type: "POST",
                    url: "filter.php",
                    data: { subcategories: sc, max_price: maxPrice, data: "admin" },
                    success: function (response) {
                        $(".product-container").html(response); // Update the product list
                        updatePagination(); // Update pagination
                    },
                    error: function () {
                        alert("An error occurred while fetching data.");
                    }
                });
            }

            // Function to update the range value display
            function updateRange(value) {
                $('.range-value').text(`Price: ₹100 — ₹${value}`);

                let percentage = (value / 10000) * 100;
                $('.range-slider').css('background', `linear-gradient(to right, black 0%, black ${percentage}%, #ddd ${percentage}%, #ddd 100%)`);
            }

            // Function to update pagination
            function updatePagination() {
                $.ajax({
                    type: "POST",
                    url: "pagination.php",
                    data: { page: <?php echo $page; ?>, filters: $('.subcategory:checked').serialize(), max_price: $('.range-slider').val() },
                    success: function (response) {
                        $("#paginationContainer").html(response); // Update the pagination container
                    },
                    error: function () {
                        alert("An error occurred while fetching pagination.");
                    }
                });
            }
        });

        const shadeSelector = document.getElementById('shadeSelector');
        const shadeGrid = document.getElementById('shadeGrid');
        const selectedShadeName = document.getElementById('selectedShadeName');

        let selectedProductId = null;
        let selectedShadeId = null;

        function openShadeModal(productId, event) {
            event.preventDefault(); // Prevent form submission
            selectedProductId = productId;

            console.log("openShadeModal called with productId:", productId); // Debugging

            // Fetch shades for the selected product using AJAX
            $.ajax({
                type: "POST",
                url: "fetch_shades.php", // File to fetch shades
                data: { product_id: productId },
                success: function (response) {
                    console.log("Response from fetch_shades.php:", response); // Debugging

                    try {
                        const productShades = JSON.parse(response);
                        console.log("Parsed shades:", productShades); // Debugging

                        // Clear previous shades
                        shadeGrid.innerHTML = '';

                        // Add shades to the modal
                        productShades.forEach(shade => {
                            const shadeCircle = document.createElement('div');
                            shadeCircle.className = 'shade-circle';
                            shadeCircle.style.backgroundColor = shade.hex_value; // Use hex_value from the database
                            shadeCircle.setAttribute('data-shade-id', shade.color_id);
                            shadeCircle.setAttribute('onclick', `selectShade(${shade.color_id}, '${shade.name}')`);
                            shadeGrid.appendChild(shadeCircle);
                        });

                        // Show modal
                        shadeSelector.classList.add('active');
                        console.log("Modal should be visible now."); // Debugging
                    } catch (error) {
                        console.error("Error parsing JSON response:", error);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        }

        function closeShadeModal() {
            shadeSelector.classList.remove('active');
            selectedProductId = null;
            selectedShadeId = null;
        }

        function selectShade(shadeId, shadeName) {
            console.log("selectShade called with shadeId:", shadeId, "and shadeName:", shadeName); // Debugging

            // Remove the 'selected' class from all shade circles
            const shadeCircles = document.querySelectorAll('.shade-circle');
            shadeCircles.forEach(circle => circle.classList.remove('selected'));

            // Add the 'selected' class to the clicked shade circle
            const selectedCircle = document.querySelector(`.shade-circle[data-shade-id="${shadeId}"]`);
            if (selectedCircle) {
                selectedCircle.classList.add('selected');
            }

            // Update the selected shade name and ID
            selectedShadeId = shadeId;
            selectedShadeName.textContent = shadeName;
            console.log("Selected shade ID:", selectedShadeId); // Debugging
        }

        function addToCartWithShade() {
            console.log("addToCartWithShade called with selectedShadeId:", selectedShadeId); // Debugging

            if (selectedShadeId) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'cart_action.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onload = function () {
                    if (xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.status === 'success') {
                            loadCart();
                            // Close shade modal
                            closeShadeModal();
                            showCartAlert('✅ Product added to cart!');
                        } else if (response.status === 'error' && response.message === 'User not logged in') {
                            window.location.href = 'login.php';
                            return;
                        }
                    }
                };

                xhr.send(`action=add&id=${selectedProductId}&shade_id=${selectedShadeId}`);
            } else {
                document.getElementById("selectedShadeName").textContent = "*Please select a shade!";
            }
        }

        function showCartAlert(message) {
            var alertBox = document.getElementById('cartAlert');
            var alertMessage = document.getElementById('cartAlertMessage');

            alertMessage.textContent = message;
            alertBox.classList.add('show');

            var progressBar = document.querySelector('.progress-bar');
            progressBar.style.animation = 'none';
            setTimeout(() => progressBar.style.animation = 'progress 3s linear forwards', 10);

            setTimeout(function () {
                alertBox.classList.remove('show');
            }, 3000);
        }

        function loadCart() {
            $.post("cart_action.php", function (data) {
                const response = JSON.parse(data);
                $(".cart-container").html(response.cartContent);
                $(".total-price").text("₹" + response.totalPrice);
                $(".items__count").text(response.distinctProductCount);
                $(".checkout-container").html(response.checkoutButton);
            });
        }
    </script>

    <script>
        $(document).ready(function () {
            // Function to apply filters
            function applyFilters() {
                var sc = $('.subcategory:checked').serialize(); // Get selected subcategories
                var max_price = $('.range-slider').val(); // Get selected price range

                // Send both filters together in the AJAX request
                $.ajax({
                    type: "POST",
                    cache: false,
                    url: "filter.php",
                    data: {
                        subcategories: sc,
                        max_price: max_price,
                        data: "admin"
                    },
                    success: function (response) {
                        $(".product-container").html(response); // Update the product container
                        updatePagination(); // Update pagination
                    },
                    error: function () {
                        alert("An error occurred while fetching data.");
                    }
                });
            }

            // Apply filters when subcategory is changed
            $('.subcategory').on('change', function () {
                applyFilters();
            });

            // Apply filters when price range is changed
            $('.range-slider').on('input', function () {
                var value = $(this).val();
                updateRange(value); // Update the range slider UI
                applyFilters(); // Apply filters
            });

            // Function to update the range slider UI
            function updateRange(value) {
                document.querySelector('.range-value').textContent = `Price: ₹100 — ₹${value}`;

                let percentage = (value / 10000) * 100;
                document.querySelector('.range-slider').style.background =
                    `linear-gradient(to right, black 0%, black ${percentage}%, #ddd ${percentage}%, #ddd 100%)`;
            }

            // Function to toggle filter visibility
            function toggleFilter(id) {
                let element = document.getElementById(id);
                let icon = document.getElementById(id + "-icon");
                if (element.style.display === "block") {
                    element.style.display = "none";
                    icon.textContent = "+";
                } else {
                    element.style.display = "block";
                    icon.textContent = "-";
                }
            }

            // Function to update pagination
            function updatePagination() {
                $.ajax({
                    type: "POST",
                    url: "pagination.php",
                    data: { page: <?php echo $page; ?>, filters: $('.subcategory:checked').serialize(), max_price: $('.range-slider').val() },
                    success: function (response) {
                        $("#paginationContainer").html(response); // Update the pagination container
                    },
                    error: function () {
                        alert("An error occurred while fetching pagination.");
                    }
                });
            }
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>
