<?php
include 'header.php';
include 'conn.php'; // Include your DB connection file

if (isset($_GET['pid'])) {
    $pid = intval($_GET['pid']); // Sanitize input

    // Fetch product details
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
		WHERE p.pid =$pid";

    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_array($result);
    $cid = $product['cat_id'];

    $mainImage = $laravelBaseUrl . $product['image'];

    // Decode extra images safely
    $decodedImages = [];
    $extraImages = [];

    if (!empty($product['extra_images'])) {
        // Attempt to decode
        $decodedImages = json_decode($product['extra_images'], true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedImages)) {
            // Ensure $laravelBaseUrl is available inside the function
            $extraImages = array_map(function ($img) use ($laravelBaseUrl) {
                return $laravelBaseUrl . $img;
            }, $decodedImages);
        } else {
            echo "JSON Decode Error: " . json_last_error_msg();
        }
    }

    // Fetch color images
    $colorImages = [];
    $colorQuery = "SELECT color_image FROM color_tbl WHERE pid = $pid";
    $colorResult = mysqli_query($conn, $colorQuery);
    while ($colorRow = mysqli_fetch_assoc($colorResult)) {
        $colorImages[] = $laravelBaseUrl . $colorRow['color_image'];
    }

    // Merge images
    $allImages = array_merge([$mainImage], $extraImages, $colorImages);
} else {
    header("Location: product_details.php");
    exit;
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
$isWishlisted = in_array($product['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Description Page</title>
    <style>
        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .image-gallery {
            display: flex;
            gap: 1rem;
        }

        .thumbnails {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .thumbnail {    
    width: 135px;
            height: 80px;
            border: 1px solid #e5e5e5;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbnail.active {
            border-color: #000;
        }

        .main-image {
            flex-grow: 1;
            overflow: hidden;
        }

        .main-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease-out;
        }

        /* Product Info */
        .products-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .brand {
            font-size: 0.9rem;
            color: #666;
        }

        .title {
            font-size: 2rem;
            margin: 0;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stars {
            color: black;
            font-size: 30px;
        }

        .review-link {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
        }

        .viewing-now,
        .hot-selling {
            font-size: 0.9rem;
            color: #666;
        }

        /* Selectors */
        .selectors {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .color-selector,
        .weight-selector {
            display: flex;
            flex-direction: column;
            gap: 1.0rem;
        }

        .color-options,
        .weight-options {
            display: flex;
            gap: 1.5rem;
        }

        .color-option {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .color-option.selected {
            transform: scale(1.2);
            box-shadow: 0 0 0 2px white, 0 0 0 3px #000;
        }

        .weight-option {
            padding: 0.5rem 1rem;
            border: 1px solid #e5e5e5;
            background: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .weight-option.selected {
            background: #000;
            color: white;
        }

        /* Quantity Selector */
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-button {
            width: 40px;
            height: 40px;
            border: 1px solid #e5e5e5;
            background: none;
            cursor: pointer;
        }

        .quantity-input {
            width: 60px;
            height: 40px;
            text-align: center;
            border: 1px solid #e5e5e5;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
        }

        .add-to-cartp,
        .buy-now {
            flex: 1;
            padding: 1rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .add-to-cartp {
            background: #000;
            color: white;
        }

        .buy-now {
            background: #e5e5e5;
        }

        /* Tabs styling */
        .tabs {
            margin-top: 1rem;
        }

        .tab-buttons {
            display: flex;
            gap: 2rem;
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 2rem;
        }

        .tab-button {
            padding: 1rem 0;
            background: none;
            border: none;
            font-size: 1.1rem;
            color: #666;
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
        }

        .tab-button:hover {
            color: #000;
        }

        .tab-button.active {
            color: #000;
            font-weight: 600;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #000;
        }

        .tab-content {
            padding: 1rem 0;
        }

        .tab-content.hidden {
            display: none;
        }

        /* Reviews styling */
        .review-stats {
            margin-bottom: 2rem;
        }

        .review {
            padding: 1rem;
            border: 1px solid #e5e5e5;
            margin-bottom: 1rem;
        }

        .review-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .reviewer {
            font-weight: 600;
        }

        .review-date {
            font-size: 0.9rem;
            color: #666;
        }

        .review-rating {
            color: #ffd700;
        }

        .review-content {
            line-height: 1.6;
        }

        .review-form {
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group textarea,
        .form-group input[type="text"],
        .form-group input[type="email"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e5e5;
            border-radius: 4px;
        }

        .star-input {
            color: #ffd700;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .submit-review {
            padding: 1rem 2rem;
            background: #000;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .image-gallery {
                flex-direction: column-reverse;
            }

            .thumbnails {
                flex-direction: row;
                justify-content: center;
            }

            .action-buttons {
                flex-direction: column;
            }

            .tab-buttons {
                gap: 1rem;
            }
        }

        .delivery-options {
            margin-top: 10px;
        }

        .pincode-check {
            display: flex;
            align-items: center;
            padding: 8px;
            border-radius: 5px;
        }

        .a {
            flex: 1;
            border: none;
            outline: none;
            padding: 5px;
        }

        #delivery-result {
            margin-top: 5px;
            font-size: 14px;
        }

        .alert {
            padding: 12px 16px;
            margin-top: 10px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease-in-out;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .warning {
            background-color: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert:hover {
            transform: scale(1.02);
        }

        .edit-review-btn,
        .delete-review-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin-left: 5px;
        }

        .edit-review-btn i {
            color: black; /* Green for edit */
        }

        .delete-review-btn i {
            color: black; /* Red for delete */
        }

        .review {
            position: relative; /* Ensure relative positioning */
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .review-header {
            display: flex;
            align-items: center;
            position: relative; /* Allows absolute positioning of the buttons */
        }

        .review-actions {
            position: absolute;
            top: 0;
            right: 0;
            display: flex;
            gap: 5px;
        }

        .review-actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .review {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Hover effect */
        .review:hover {
            transform: translateY(-3px);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Header section */
        .review-header {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 10px;
            position: relative;
        }

        /* Action buttons in the top-right */
        .review-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 5px;
        }

        /* User avatar styling */
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #ddd;
            object-fit: cover;
        }

        /* Reviewer name & date container */
        .review-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Reviewer name */
        .reviewer {
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }

        /* Review date */
        .review-date {
            font-size: 13px;
            color: #888;
        }

        /* Star rating section */
        .stars {
            display: flex;
            align-items: center;
            font-size: 16px;
            color: #FFD700;
        }

        .stars i {
            transition: transform 0.2s;
        }

        .stars i:hover {
            transform: scale(1.1);
        }

        /* Review content section */
        .review-content {
            font-size: 14px;
            color: #555;
            line-height: 1.6;
            padding: 8px 0;
        }

        .reviews-container {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .review-list {
            width: 50%;
        }

        .add-review {
            width: 45%;
        }

        .stars {
            color: #FFD700;
            margin-top: 5px;
        }

        .star-rating {
            display: flex;
            gap: 5px;
            cursor: pointer;
        }

        .star-rating i {
            font-size: 20px;
            color: white;
            -webkit-text-stroke: 1px black;
            transition: color 0.3s, -webkit-text-stroke 0.3s;
        }

        .star-rating i.selected {
            color: #FFD700;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group-row {
            display: flex;
            gap: 10px;
        }

        .submit-review {
            background: black;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-review:hover {
            background: #333;
        }

        .confirmation-box {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            text-align: center;
            width: 300px;
        }

        .confirmation-content p {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .confirmation-content button {
            padding: 8px 16px;
            border: none;
            margin: 5px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
        }

        .confirmation-content .confirm-yes {
            background: #dc3545;
            color: white;
        }

        .confirmation-content .confirm-no {
            background: #6c757d;
            color: white;
        }
.message-container {
    font-size: 14px;
    color: red;
    margin-top: 10px;
    display: none; /* Initially hidden */
}

.message-container.visible {
    display: block; /* Show when needed */
}

    </style>
</head>
<body>
	<div id="shadeSelector" class="shade-selector-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Select Shade</h3>
                <button class="close-button" onclick="closeShadeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="shadeGrid" class="shade-grid">

            </div>
            <div class="modal-footer">
                <div class="shade-info">
                    <div>
                        Shade: <span id="selectedShadeName">Select a shade</span>
                    </div>
                </div>
                <div class="modal-actions">

                    <button class="add-cart-button" onclick="addToCartWithShadeBestseller()">ADD TO CART</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: 4%;">
        <div class="product-grid">
            <div class="image-gallery">
                <div class="thumbnails">
                    <?php foreach ($allImages as $index => $img): ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" alt="Product Thumbnail" class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>">
                    <?php endforeach; ?>
                </div>
                <div class="main-image">
                    <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="Product Main Image">
                </div>
            </div>

            <div class="products-info">
                <br><br><br>
                <div class="brand" style="font-size: 16px;">Brand:  <?php  if (!empty($product['admin_name'])) { echo $product['admin_name']; } elseif (!empty($product['brand_name'])) { echo $product['brand_name'];} else {echo "N/A"; }?></div>
                <h1 class="title" style="line-height: 3.0rem;font-size: 26px;"><?php echo htmlspecialchars($product['pname']); ?></h1>
                <div class="brand" style="font-size: 18px;">Category: <?php echo htmlspecialchars($product['category_name']); ?></div>
                <div class="price" style="font-size: 20px;">₹<?php echo htmlspecialchars($product['price']); ?></div>

<?php
// Fetch total sales count for this product
$salesQuery = "SELECT SUM(od.qty) as total_sold 
               FROM order_details od
               JOIN order_tbl o ON od.order_id = o.order_id
               JOIN payment_tbl p ON o.order_id = p.order_id
               WHERE od.pid = '$pid'
               AND o.order_status = 'completed' 
               AND p.payment_status = 'Completed'";
$salesResult = mysqli_query($conn, $salesQuery);
$salesData = mysqli_fetch_assoc($salesResult);
$totalSold = $salesData['total_sold'] ?? 0;
?>
				 <!-- Sales Count Display -->
				 <div class="sales-count" style="display: flex; align-items: center; gap: 6px; font-size: 15px; font-weight: 600; color: #333;">
    <i class="fas fa-shopping-bag" style="font-size: 14px;"></i> 
    <span style="color: #222;"><?php echo number_format($totalSold); ?></span> 
    <span style="color: #666;">units sold</span>
</div>


                <?php
                // Fetch ratings and reviews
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

                <div class="rating">
                    <span class="stars" style="font-size:15px">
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
                    </span><span style="color:black;font-size:18px;"> (<?php echo number_format($avg_rating, 1); ?> / 5) </span>
                    <button class="review-link" style="font-size:15px;" onclick="switchTab('reviews')">
                        (<?php echo $total_reviews; ?> customer reviews)
                    </button>
                </div>

                          <div class="color-selector">
    <label>Color</label>
    <div class="color-options" id="color-options">
        <!-- Color options will be dynamically populated here -->
    </div>
    <div class="message-container" id="message-container" style="margin-top: 10px; color: red;"></div>
</div>

                <div class="action" style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" style="background: white; border: 1px solid #ccc; padding: 10px; border-radius: 8px; cursor: pointer;width: 47px;height: 50px;">
                        <i class="wishlist-icon <?php echo $isWishlisted; ?>" data-id="<?php echo $product['pid']; ?>" style="<?php echo ($isWishlisted == 'fas fa-heart') ? 'color:red;' : ''; ?> font-size: large;"></i>
                    </button>
                    <button class="add-to-cartp" name="btn" id="add" type="submit"
                        style="flex: 1; background-color: black; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;"
                        <?php if (!empty($decodedImages)): ?> <?php endif; ?>>
                        Add to Cart
                    </button>

                </div>

                <div class="delivery-options" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; margin-top: 15px; background-color: #f9f9f9;">
                    <label style="font-weight: bold; display: block; margin-bottom: 8px;">
                        <i class="fas fa-map-marker-alt"></i> Delivery Options
                    </label>
                    <div class="pincode-check form-group" style="display: flex; gap: 8px;">
                        <input type="text" id="pincode" class="a" placeholder="Enter pincode" maxlength="6" autocomplete="off"
                            style="padding: 10px; border: 1px solid #ccc; border-radius: 6px; flex: 1;">
                        <button id="check-btn"
                            style="background-color: white; color: black; border: 1px solid #ccc; padding: 10px; border-radius: 6px; cursor: pointer;">
                            Check
                        </button>
                    </div>
                    <p id="delivery-result" style="margin-top: 5px; font-size: 0.9rem; color: green;"></p>
                </div>
            </div>
        </div>

        <br>
        <div class="tabs">
           <?php


// Get product ID from URL or other source
$hasOrdered = false;
if (isset($_SESSION['user_id'])) {
    $productId = $pid; // Make sure $pid is your product ID
    $userId = $_SESSION['user_id'];
    
    $orderCheckQuery = "SELECT COUNT(*) as count 
                       FROM order_details od
                       JOIN order_tbl o ON od.order_id = o.order_id
                       JOIN payment_tbl p ON o.order_id = p.order_id
                       WHERE p.user_id = ? 
                       AND od.pid = ?
                       AND o.order_status = 'completed'
                       AND p.payment_status = 'Completed'";
    
    $stmt = $conn->prepare($orderCheckQuery);
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $hasOrdered = ($row['count'] > 0);
}
?>

<nav class="tab-buttons" role="tablist">
                <button role="tab" class="tab-button active" data-tab="description" style="font-size: 16px;">
                    Description
                </button>
                <button role="tab" class="tab-button" data-tab="reviews" style="font-size: 16px;">
                    Reviews
                </button>
            </nav>

            <div class="tab-content" id="description-tab">
                <h2>Description</h2><br>
                <p>
                    <?php echo strip_tags($product['description'], '<h3><strong><em><p><br>'); ?>
                </p>
            </div>
        </div>

        <div class="tab-content hidden" id="reviews-tab">
            <h2>Customer Reviews</h2>
            <br>
            <div class="reviews-container">
                <div class="review-list">
                    <?php
                    $top_reviews_query = "SELECT r.*, c.name AS customer_name
                                          FROM rating_tbl r
                                          JOIN customer_tbl c ON r.cid = c.cid
                                          WHERE r.pid = '$pid'
                                          ORDER BY r.rating DESC, r.created_at DESC
                                          LIMIT 4";
                    $top_reviews_result = mysqli_query($conn, $top_reviews_query);

                    if (mysqli_num_rows($top_reviews_result) > 0):
                        while ($review = mysqli_fetch_assoc($top_reviews_result)): ?>
                            <div class="review">
                                <div class="review-header">
                                    <img src="https://www.gravatar.com/avatar/00000000000000000000000000000000?d=mp&f=y" alt="User" class="avatar">
                                    <div>
                                        <div class="reviewer"><strong><?php echo htmlspecialchars($review['customer_name']); ?></strong></div>
                                        <div class="review-date"><?php echo date("F j, Y", strtotime($review['created_at'])); ?></div>
                                    </div>
                                </div>
                                <div class="stars">
                                    <?php
                                    $full_stars = floor($review['rating']);
                                    $half_star = ($review['rating'] - $full_stars) >= 0.5 ? 1 : 0;
                                    $empty_stars = 5 - ($full_stars + $half_star);

                                    for ($i = 0; $i < $full_stars; $i++) {
                                        echo '<i class="fas fa-star"></i>';
                                    }
                                    if ($half_star) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    }
                                    for ($i = 0; $i < $empty_stars; $i++) {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['cid']): ?>
                                    <div class="review-actions">
                                        <button class="edit-review-btn" data-id="<?php echo $review['rid']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-review-btn" data-id="<?php echo $review['rid']; ?>">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <p class="review-content"><?php echo nl2br(htmlspecialchars($review['review'])); ?></p>
                            </div>
                        <?php endwhile;
                    else: ?>
                        <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
                    <?php endif; ?>
                </div>

           
<div class="add-review">
    <h2>Add a Review</h2>
    <br>
    <form class="review-form" id="review-form" data-pid="<?php echo $pid; ?>">
        <div class="form-group">
            <label>Rating</label>
            <div class="star-rating">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
            </div>
            <input type="hidden" id="rating" name="rating">
            <div id="rating-error" class="error-message" style="color: red; display: none;"></div>
        </div>

        <div class="form-group">
            <label>Your Review</label>
            <textarea id="review_text" rows="5" placeholder="Write your review here..."></textarea>
            <div id="review-error" class="error-message" style="color: red; display: none;"></div>
        </div>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="submit-review" style="color:white;">Submit Review</a>
			
        <?php else: ?>
            <?php if($hasOrdered): ?>
                <button type="submit" class="submit-review">Submit Review</button>
            <?php else: ?>
                <button type="button" class="submit-review locked" disabled>
                    Submit Review <i class="fas fa-lock" style="margin-left: 5px;"></i>
                </button>
                <div class="lock-message" style="color: #666; margin-top: 10px;">
                    You must purchase this product before leaving a review*
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </form>
<style>
   .sales-count i {
        margin-right: 5px;
        color: #666;
    }
    .submit-review.locked {
        opacity: 0.6;
        cursor: not-allowed;
        background-color: #ccc !important;
    }
    
    textarea[readonly] {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }
</style>
	</div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const productId = <?php echo $pid; ?>; // Get the product ID from PHP
    let selectedShadeId = null;
    const messageContainer = document.getElementById('message-container');
    const mainImage = document.querySelector('.main-image img');
    const colorLabel = document.querySelector('.color-selector label'); // Select the color label

    // Fetch shades for the product
    fetch('fetch_shades.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}`,
    })
    .then(response => response.json())
    .then(data => {
        const colorOptionsContainer = document.getElementById('color-options');

        if (data.length > 0) {
            data.forEach(shade => {
                const colorOption = document.createElement('button');
                colorOption.className = 'color-option';
                colorOption.style.backgroundColor = shade.hex_value; // Use hex_value for background color
                colorOption.setAttribute('data-color-id', shade.color_id);
                colorOption.setAttribute('title', shade.name); // Show color name on hover
                colorOption.setAttribute('data-color-image', shade.color_image); // Store color image URL
                colorOption.setAttribute('data-color-name', shade.name); // Store color name

                // Add event listener to handle color selection
                colorOption.addEventListener('click', function () {
                    document.querySelectorAll('.color-option').forEach(option => {
                        option.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    selectedShadeId = this.getAttribute('data-color-id');
                    mainImage.src = this.getAttribute('data-color-image'); // Update main image
                    colorLabel.innerHTML = `Color : ${this.getAttribute('data-color-name')}`; // Update color label with bold name
                    document.getElementById('add').disabled = false; // Enable the "Add to Cart" button
                    messageContainer.textContent = ''; // Clear any previous message
                    messageContainer.classList.remove('visible'); // Hide the message container
                });

                colorOptionsContainer.appendChild(colorOption);
            });
        } else {
            colorOptionsContainer.innerHTML = '<p>No color options available.</p>';
            document.getElementById('add').disabled = false; // Enable the "Add to Cart" button if no shades
        }
    })
    .catch(error => {
        console.error('Error fetching color options:', error);
        document.getElementById('color-options').innerHTML = '<p>Error loading color options.</p>';
    });

    // Handle "Add to Cart" button click
    document.getElementById('add').addEventListener('click', function (event) {
        event.preventDefault();
        if (selectedShadeId || !document.querySelector('.color-option')) {
            addToCartWithShade();
        } else {
            messageContainer.textContent = '*Please select a color before adding to cart';
            messageContainer.classList.add('visible'); // Show the message container
        }
    });
    function addToCartWithShade() {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'cart_action.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.status === 'success') {
                    loadCart();
					showCartAlert('✅ Product added to cart!');
                } else if (response.status === 'error' && response.message === 'User not logged in') {
                    window.location.href = 'login.php';
                    return;
                }
            }
        };

        xhr.send(`action=add&id=${productId}&shade_id=${selectedShadeId || ''}`);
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

    function showCartAlert(message) {
        var alertBox = document.getElementById('cartAlert');
        var alertMessage = document.getElementById('cartAlertMessage');

        alertMessage.textContent = message;
        alertBox.classList.add('show');

        var progressBar = document.querySelector('.progress-bar');
        progressBar.style.animation = 'none';
        setTimeout(() => progressBar.style.animation = 'progress 3s linear forwards', 10);

        setTimeout(function() {
            alertBox.classList.remove('show');
        }, 3000);
    }
            // Handle Edit Review Button Click
            document.querySelectorAll(".edit-review-btn").forEach((button) => {
                button.addEventListener("click", function () {
                    const reviewId = this.getAttribute("data-id");

                    // Fetch review details from database
                    fetch(`get_review.php?review_id=${reviewId}`)
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === "success") {
                                document.getElementById("review_text").value = data.review;
                                document.getElementById("rating").value = data.rating;
                                document.getElementById("review-form").setAttribute("data-review-id", reviewId);
                                document.getElementById("review-form").setAttribute("data-action", "update");
                                updateStarRatingUI(data.rating);
                                clearValidationMessages();
                            } else {
                                showToast("Error fetching review details.", "error");
                            }
                        })
                        .catch((error) => console.error("Error:", error));
                });
            });

            // Handle Star Rating Click
            document.querySelectorAll(".star-rating i").forEach((star) => {
                star.addEventListener("click", function () {
                    const ratingValue = parseInt(this.getAttribute("data-value"));
                    document.getElementById("rating").value = ratingValue;
                    updateStarRatingUI(ratingValue);
                    clearValidationMessages();
                });
            });

            // Function to Update Star UI
            function updateStarRatingUI(rating) {
                document.querySelectorAll(".star-rating i").forEach((star) => {
                    const starValue = parseInt(star.getAttribute("data-value"));
                    star.classList.remove("selected", "half-selected");

                    if (starValue <= Math.floor(rating)) {
                        star.classList.add("selected"); // Full star
                    } else if (starValue === Math.ceil(rating) && rating % 1 !== 0) {
                        star.classList.add("half-selected"); // Half star
                    }
                });
            }

            // Handle Delete Review with Yes/No Confirmation
            document.querySelectorAll(".delete-review-btn").forEach((button) => {
                button.addEventListener("click", function () {
                    const reviewId = this.getAttribute("data-id");
                    const pid = document.getElementById("review-form").getAttribute("data-pid");

                    showConfirmation("Are you sure you want to delete this review?", () => {
                        fetch("submit_rating.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: `review_id=${reviewId}&action=delete&pid=${pid}`,
                        })
                            .then((response) => response.json())
                            .then((data) => {
                                if (data.status === "success") {
                                    showToast("Review deleted successfully.", "success");
                                    setTimeout(() => location.reload(), 1500);
                                } else {
                                    showToast("Failed to delete review.", "error");
                                }
                            })
                            .catch((error) => console.error("Error:", error));
                    });
                });
            });

            // Handle Form Submission (Insert & Update Review)
            document.getElementById("review-form").addEventListener("submit", function (event) {
                event.preventDefault();

                const reviewId = this.getAttribute("data-review-id") || "";
                const action = this.getAttribute("data-action") || "submit";
                const rating = document.getElementById("rating").value;
                const reviewText = document.getElementById("review_text").value.trim();
                const pid = this.getAttribute("data-pid");

                clearValidationMessages(); // Clear previous validation messages

                let isValid = true;

                if (!rating) {
                    showValidationMessage("rating-error", "Please select a rating.");
                    isValid = false;
                }

                if (reviewText.length < 10) {
                    showValidationMessage("review-error", "Review must be at least 10 characters long.");
                    isValid = false;
                }

                if (!isValid) return; // Stop if validation fails

                // Show confirmation popup before inserting/updating review
                showConfirmation(
                    `Are you sure you want to ${action === "update" ? "update" : "submit"} this review?`,
                    () => {
                        const formData = new URLSearchParams();
                        formData.append("pid", pid);
                        formData.append("review_id", reviewId);
                        formData.append("rating", rating);
                        formData.append("review", reviewText);
                        formData.append("action", action);

                        fetch("submit_rating.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: formData.toString(),
                        })
                            .then((response) => response.json())
                            .then((data) => {
                                if (data.status === "success") {
                                    showToast(data.message, "success");
                                    setTimeout(() => location.reload(), 1500);
                                } else {
                                    showToast("Failed to submit review.", "error");
                                }
                            })
                            .catch((error) => console.error("Error:", error));
                    }
                );
            });

            // Function to Show Validation Messages
            function showValidationMessage(elementId, message) {
                const errorElement = document.getElementById(elementId);
                if (errorElement) {
                    errorElement.textContent = message;
                    errorElement.style.display = "block";
                }
            }

            // Function to Clear Validation Messages
            function clearValidationMessages() {
                document.querySelectorAll(".error-message").forEach((el) => {
                    el.textContent = "";
                    el.style.display = "none";
                });
            }

            // Function to Show Toast Notification
            function showToast(message, type) {
                let toast = document.createElement("div");
                toast.className = `toast-message ${type}`;
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.style.opacity = "0";
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            }

            // Function to Show Yes/No Confirmation Box
            function showConfirmation(message, callback) {
                let confirmationBox = document.createElement("div");
                confirmationBox.className = "confirmation-box";
                confirmationBox.innerHTML = `
                    <div class="confirmation-content">
                        <p>${message}</p>
                        <button class="confirm-yes">Yes</button>
                        <button class="confirm-no">No</button>
                    </div>
                `;
                document.body.appendChild(confirmationBox);

                confirmationBox.querySelector(".confirm-yes").addEventListener("click", function () {
                    callback();
                    confirmationBox.remove();
                });

                confirmationBox.querySelector(".confirm-no").addEventListener("click", function () {
                    confirmationBox.remove();
                });
            }

            // Function to Update Rating Display on the Page
            function updateRatingDisplay(avgRating, totalReviews) {
                const ratingContainer = document.querySelector(".rating .stars");
                const reviewCount = document.querySelector(".review-link");

                if (ratingContainer && reviewCount) {
                    let fullStars = Math.floor(avgRating);
                    let halfStar = (avgRating - fullStars) >= 0.5 ? 1 : 0;
                    let emptyStars = 5 - (fullStars + halfStar);

                    let starHTML = "";
                    for (let i = 0; i < $full_stars; i++) {
                        starHTML += '<i class="fas fa-star"></i>';
                    }
                    if ($half_star) {
                        starHTML += '<i class="fas fa-star-half-alt"></i>';
                    }
                    for (let i = 0; i < $empty_stars; i++) {
                        starHTML += '<i class="far fa-star"></i>';
                    }

                    ratingContainer.innerHTML = `${starHTML} (${avgRating} / 5)`;
                    reviewCount.innerHTML = `(${totalReviews} customer reviews)`;
                }
            }
        });
		
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ==================== Image Gallery & Zoom ====================
            const thumbnails = document.querySelectorAll('.thumbnail');
            const mainImage = document.querySelector('.main-image img');

            if (thumbnails.length > 0 && mainImage) {
                thumbnails.forEach(thumbnail => {
                    thumbnail.addEventListener('click', () => {
                        thumbnails.forEach(t => t.classList.remove('active'));
                        thumbnail.classList.add('active');
                        mainImage.src = thumbnail.src;
                        initializeZoom(mainImage);
                    });
                });

                initializeZoom(mainImage);
            }

            function initializeZoom(imageElement) {
                const mainImageContainer = imageElement.parentElement;

                mainImageContainer.addEventListener('mouseenter', () => {
                    imageElement.style.transform = 'scale(2)'; // Apply zoom
                });

                mainImageContainer.addEventListener('mouseleave', () => {
                    imageElement.style.transform = 'scale(1)'; // Reset zoom
                });
            }

            // ==================== Tabs Functionality ====================
                const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            if (tabButtons.length > 0 && tabContents.length > 0) {
                tabButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        const tabId = button.getAttribute('data-tab');
                        switchTab(tabId);
                    });
                });

                function switchTab(tabId) {
                    tabButtons.forEach(button => button.classList.remove('active'));
                    tabContents.forEach(content => content.style.display = 'none');

                    document.querySelector(`.tab-button[data-tab="${tabId}"]`).classList.add('active');
                    document.getElementById(`${tabId}-tab`).style.display = 'block';
                }

                // Set default active tab
                switchTab('description');
            }
        });

    </script>
	
    <script>
        document.getElementById('check-btn').addEventListener('click', function() {
            let pincode = document.getElementById('pincode').value.trim();
            let resultBox = document.getElementById('delivery-result');

            if (pincode.length !== 6 || isNaN(pincode)) {
                resultBox.innerHTML = `
                    <div class="alert error">
                        ❌ <strong>Invalid Pincode:</strong> Please enter a valid 6-digit pincode.
                    </div>`;
                return;
            }

            fetch('check_pincode.php?pincode=' + pincode)
            .then(response => response.json())
            .then(data => {
                if (data.status === "available") {
                    resultBox.innerHTML = `
                        <div class="alert success">
                            ✅ <strong>Delivery Available:</strong> We deliver to your location!
                        </div>`;
                } else if (data.status === "not_available") {
                    resultBox.innerHTML = `
                        <div class="alert warning">
                            ⚠️ <strong>Delivery Unavailable:</strong> Sorry, we do not deliver to your location.
                        </div>`;
                } else {
                    resultBox.innerHTML = `
                        <div class="alert error">
                            ❌ <strong>Error:</strong> Something went wrong. Please try again.
                        </div>`;
                }
            })
            .catch(error => {
                console.error("Error:", error);
                resultBox.innerHTML = `
                    <div class="alert error">
                        ❌ <strong>Error:</strong> Unable to check pincode. Please try again later.
                    </div>`;
            });
        });
    </script>

<?php
// Database connection (assuming $conn is already established)
$query1 = "SELECT p.*, c.name AS category_name, sc.name AS subcategory_name
          FROM product_tbl p
          JOIN sub_category sc ON p.subcat_id = sc.subcat_id
          JOIN category c ON sc.cat_id = c.cat_id
          WHERE p.status = 'Approved'
          AND sc.status = 'Approved'
          AND c.status = 'Approved'
          AND c.cat_id = $cid LIMIT 6";

$data = mysqli_query($conn, $query1);
// Fetch shades for each product
$shades = [];
$shade_query = "SELECT * FROM color_tbl";
$shade_result = mysqli_query($conn, $shade_query);
while ($row = mysqli_fetch_assoc($shade_result)) {
    $shades[$row['pid']][] = $row;
}
?>

    <style>
        /* Product Container */

        /* Select Shade Button */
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
        /* Product Card */

        .product-card:hover {
            transform: translateY(-5px);
        }

        /* Product Image */
        .product-image {
            position: relative;
            width: 100%;
            height: 280px; /* Increased height */
            background-color: #f2f2f2;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.3s ease-in-out;
        }

        .product-image img:last-child {
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
        }

        .product-image:hover img:first-child {
            opacity: 0;
        }

        .product-image:hover img:last-child {
            opacity: 1;
        }

        /* Discount Tag */
        .discount-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #000;
            color: #fff;
            font-size: 12px;
            padding: 5px 8px;
            border-radius: 3px;
        }

        /* Product Info */
        .product-info {
            padding: 15px;
            text-align: center;
        }

        /* Add to Cart Button */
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

        .product-card:hover .add-to-cart {
            display: inline-block; /* Show on hover */
        }

        /* Product Rating */
        .product-rating {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 2px;
            gap: 5px;
            font-size: 12px;
            color: #ffba00;
        }

        /* Wishlist Icon */
        .wishlist-icon {
            color: #ff0000; /* Red color for wishlist */
            transition: color 0.3s;
        }

        .wishlist-icon:hover {
            color: #cc0000; /* Darker red on hover */
        }

        /* Hover Icons */
        .hover-icons {
            position: absolute;
            top: 25%;
            right: 10px;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .hover-icons i {
            background-color: #fff;
            color: #333;
            font-size: 14px;
            padding: 10px;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .product-card:hover .hover-icons {
            opacity: 1;
        }

        /* Scroll Buttons */
        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            cursor: pointer;
            padding: 15px;
            border-radius: 50%;
            font-size: 24px;
            z-index: 1000;
        }

        .scroll-left {
            left: 10px; /* Adjust this value */
        }

        .scroll-right {
            right: 10px; /* Adjust this value */
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .product-card {
                flex: 0 0 calc(33.33% - 20px);
            }
        }

        @media (max-width: 768px) {
            .product-card {
                flex: 0 0 calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .product-card {
                flex: 0 0 calc(100% - 20px);
            }
        }

        /* Old Scrollbar Styling */
        .product-container::-webkit-scrollbar {
            height: 8px; /* Thicker scrollbar */
        }

        .product-container::-webkit-scrollbar-track {
            background: #f1f1f1; /* Light gray track */
            border-radius: 10px;
        }

        .product-container::-webkit-scrollbar-thumb {
            background: #888; /* Dark gray thumb */
            border-radius: 10px;
        }

        .product-container::-webkit-scrollbar-thumb:hover {
            background: #555; /* Darker gray on hover */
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
.product-container {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 15px;
    padding-right: 40px; /* Ensure space for the last product */
    width: 100%; /* Full width */
    max-width: 100%; /* Ensure it doesn't exceed the parent container */
}

.product-card {
    flex: 0 0 calc(25% - 20px); /* Adjust the percentage as needed */
    text-align: center;
    border: none;
    border-radius: 15px;
    padding: 20px;
    background: white;
    position: relative;
    overflow: hidden;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out;
}

.product-info {
    padding: 15px;
    text-align: center;
    white-space: normal; /* Allow text to wrap */
}

.product-name, .product-category {
    white-space: normal; /* Allow text to wrap */
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* Limit to 2 lines */
    -webkit-box-orient: vertical;
}

@media (max-width: 1024px) {
    .product-card {
        flex: 0 0 calc(33.33% - 20px); /* 3 cards per row */
    }
}

@media (max-width: 768px) {
    .product-card {
        flex: 0 0 calc(50% - 20px); /* 2 cards per row */
    }
}

@media (max-width: 480px) {
    .product-card {
        flex: 0 0 calc(100% - 20px); /* 1 card per row */
    }
}
    </style>

    <section class="product__section section--padding">
        <div class="container">
            <div class="section__heading text-center mb-40">
                <h2 class="section__heading--maintitle">Related Products</h2>
            </div>

            <div class="product-container" id="productContainer">

                
					<?php while ($row = mysqli_fetch_array($data)) {
						$isWishlisted = in_array($row['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
						$extraImages = json_decode($row['extra_images']);
						$productShades = $shades[$row['pid']] ?? [];
						$mainImage = $laravelBaseUrl . $row['image'];
						$hoverImage = (!empty($extraImages) && !empty($extraImages[0])) ? $laravelBaseUrl . $extraImages[0] : $mainImage;
						?>
						
                    <div class="product-card" style="flex: 0 0 calc(30% - 20px);">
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
                            <a href="product_details.php?pid=<?php echo $row['pid']; ?>">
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
            </div>
        </div>
    </section>

     
    <script>// Scroll Functions
function scrollLeft() {
    document.getElementById('productContainer').scrollBy({
        left: -300, // Adjust this value based on your needs
        behavior: 'smooth'
    });
}

function scrollRight() {
    document.getElementById('productContainer').scrollBy({
        left: 300, // Adjust this value based on your needs
        behavior: 'smooth'
    });
}

// Get modal elements
const shadeSelector = document.getElementById('shadeSelector');
const shadeGrid = document.getElementById('shadeGrid');
const selectedShadeName = document.getElementById('selectedShadeName');

let selectedProductId = null;
let selectedShadeId = null;

// Function to open shade modal and fetch shades via AJAX
function openShadeModal(productId, event) {
    event.preventDefault(); // Prevent default link action
    selectedProductId = productId;

    console.log("Opening shade modal for Product ID:", productId);

    // Fetch shades for the selected product
    $.ajax({
        type: "POST",
        url: "fetch_shades.php", // File to fetch shades
        data: { product_id: productId },
        success: function (response) {
            console.log("AJAX Response:", response);

            try {
                let productShades = JSON.parse(response);
                console.log("Parsed Shades Data:", productShades);

                // Clear previous shades
                shadeGrid.innerHTML = '';

                if (productShades.length === 0) {
                    shadeGrid.innerHTML = '<p>No shades available</p>';
                    return;
                }

                // Add shades to the modal
                productShades.forEach((shade, index) => {
                    console.log(`Adding Shade ${index + 1}:`, shade);

                    const shadeCircle = document.createElement('div');
                    shadeCircle.className = 'shade-circle';
                    shadeCircle.style.backgroundColor = shade.hex_value || "#000"; // Use hex_value from DB

                    shadeCircle.setAttribute('data-shade-id', shade.color_id);
                    shadeCircle.onclick = function () {
                        selectShade(shade.color_id, shade.name);
                    };

                    shadeGrid.appendChild(shadeCircle);
                });

                // Show modal
                shadeSelector.classList.add('active');

            } catch (error) {
                console.error("Error parsing JSON response:", error);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
        }
    });
}



// Function to handle shade selection
function selectShade(shadeId, shadeName) {
    console.log("Selected Shade ID:", shadeId, "Name:", shadeName);

    // Remove 'selected' class from all shades
    document.querySelectorAll('.shade-circle').forEach(circle => circle.classList.remove('selected'));

    // Add 'selected' class to clicked shade
    const selectedCircle = document.querySelector(`.shade-circle[data-shade-id="${shadeId}"]`);
    if (selectedCircle) {
        selectedCircle.classList.add('selected');
    }

    // Update shade selection
    selectedShadeId = shadeId;
    selectedShadeName.textContent = shadeName;
}

// Function to add product with selected shade to cart
function addToCartWithShadeBestseller() {
    console.log("Adding to cart - Product ID:", selectedProductId, "Shade ID:", selectedShadeId);

    if (selectedShadeId) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'cart_action.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                console.log("Cart Response:", response);

                if (response.status === 'success') {
                    loadCartForBestseller();
                    closeShadeModal();
                    showCartAlert('✅ Product added to cart!');
                } else if (response.status === 'error' && response.message === 'User not logged in') {
                    window.location.href = 'login.php';
                }
            }
        };

        xhr.send(`action=add&id=${selectedProductId}&shade_id=${selectedShadeId}`);
    } else {
        // Display validation message in the shade info section
        document.getElementById("selectedShadeName").textContent = "*Please select a shade!";
    }
}	

// Function to show cart alert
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

// Function to update cart dynamically after adding a product
function loadCartForBestseller() {
    $.post("cart_action.php", function (data) {
        const response = JSON.parse(data);
        $(".cart-container").html(response.cartContent);
        $(".total-price").text("₹" + response.totalPrice);
        $(".items__count").text(response.distinctProductCount);
        $(".checkout-container").html(response.checkoutButton);
    });
}

// Function to open shade modal

// Function to close shade modal
function closeShadeModal() {
    let modal = document.getElementById("shadeSelector");
    modal.classList.remove("active");
}

    </script>
</body>
</html>

<?php
include 'footer.php';
?>
