<?php
	include 'header.php';
	include 'conn.php';
	
$query = "SELECT 
    p.pid,
    p.pname,
    p.brand_id,
    p.price,
    p.extra_images,
    p.image,
    c.name AS category_name,
    b.bname AS brand_name,
    SUM(od.qty) AS total_sold
FROM 
    product_tbl p
JOIN 
    order_details od ON p.pid = od.pid
JOIN 
    order_tbl o ON od.order_id = o.order_id
JOIN 
    payment_tbl pt ON o.order_id = pt.order_id
JOIN 
    sub_category sc ON p.subcat_id = sc.subcat_id
JOIN 
    category c ON sc.cat_id = c.cat_id
LEFT JOIN
    brand_tbl b ON p.brand_id = b.brand_id
WHERE 
    c.name = 'skincare' 
    AND o.order_status = 'completed'
    AND pt.payment_status = 'Completed'
    AND p.total_qty > 0
    AND (
        (p.brand_id IS NOT NULL AND b.status = 'Approved') 
        OR 
        (p.admin_id IS NOT NULL)
    )
GROUP BY 
    p.pid, p.pname, p.brand_id, p.price, p.extra_images, 
    p.image, c.name, b.bname
ORDER BY 
    total_sold DESC
LIMIT 10;
";		   

$data = mysqli_query($conn, $query);

$sql="SELECT 
    p.pid,
    p.pname,
    p.brand_id,
    p.price,
    p.extra_images,
    p.image,
    c.name AS category_name,
    b.bname AS brand_name,
    SUM(od.qty) AS total_sold
FROM 
    product_tbl p
JOIN 
    order_details od ON p.pid = od.pid
JOIN 
    order_tbl o ON od.order_id = o.order_id
JOIN 
    payment_tbl pt ON o.order_id = pt.order_id
JOIN 
    sub_category sc ON p.subcat_id = sc.subcat_id
JOIN 
    category c ON sc.cat_id = c.cat_id
LEFT JOIN
    brand_tbl b ON p.brand_id = b.brand_id
WHERE 
    c.name IN ('Lips', 'Eyes', 'Haircare', 'Makeup')
    AND o.order_status = 'completed'
    AND pt.payment_status = 'Completed'
    AND p.total_qty > 0
    AND (
        (p.brand_id IS NOT NULL AND b.status = 'Approved') 
        OR 
        (p.admin_id IS NOT NULL)
    )
GROUP BY 
    p.pid, p.pname, p.brand_id, p.price, p.extra_images, 
    p.image, c.name, b.bname
ORDER BY 
    total_sold DESC
LIMIT 10;
";		  
$data1 = mysqli_query($conn, $sql);
	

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

?>

<style>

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
            transition: background-color 0.3s;
			width:100%;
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
            left: -40px;
        }

        .scroll-right {
            right: -40px;
        }

        @media (max-width: 1024px) {
            .product-card {
                flex: 0 0 calc(25% - 20px);
            }
        }

        @media (max-width: 768px) {
            .product-card {
                flex: 0 0 calc(33.33% - 20px);
            }
        }

        @media (max-width: 480px) {
            .product-card {
                flex: 0 0 calc(50% - 20px);
            }
        }


/* Footer Alert Styling */
/* Scrollbar */
        .product-container::-webkit-scrollbar {
            height: 4px;
        }

        .product-container::-webkit-scrollbar-track {
            background: #ddd;
            border-radius: 10px;
        }

        .product-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .product-container::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
		
		.product-container {
		display: flex;
		gap: 20px;
		overflow-x: auto;
		scroll-behavior: smooth;
		padding: 15px;
		white-space: nowrap;
        }

        
        .product-card {
            flex: 0 0 calc(20% - 20px);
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

        .product-card:hover {
            transform: translateY(-5px);
        }

        /* Image Swap Effect */
        .product-image {
            position: relative;
            width: 100%;
            height: 300px; /* Increased height */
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

        .product-info {
            padding: 15px;
            text-align: center;
        }

        /* Hide Add to Cart button by default */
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
            transition: background-color 0.3s;
        }

        /* Show Add to Cart button on hover */
        .product-card:hover .add-to-cart {
            display: inline-block; /* Show on hover */
        }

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
[data-section] {
    opacity: 0;
    transform: translateY(50px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

[data-section].active {
    opacity: 1;
    transform: translateY(0);
}

    </style>
<main class="main__content_wrapper">
        <!-- Start slider section -->
        
      <section class="section-special bg-fixed section offer" style="background-image: url(./assets/img/index-38.jpg)">
        <div class="container">
          <div class="offer-content">
			<br><br><br><br>
		<h2 class="slider__maintitle text__primary h1" style="color:white">Beauty is Whatever <br>
				Brings Perfect</h2>
			<p class="slider__desc"style="color:white"></p>
			<a class="primary__btn slider__btn" href="shop.html">
				SHOP NOW
			</a>
			</p>
			<br><br><br><br><br><br>
          </div>

        </div>
      </section><!-- End slider section -->
		<br><br>
		 <section class="section collection"  id="collection" >
		<ul class="collection-list container">

            <li>
              <div class="collection-card has-before hover:shine">

                <h2 class="card-title">Our Collection</h2>

                <p class="card-text">Starting at <i class="fa fa-inr" aria-hidden="true" style="font-size:12px"></i>&nbsp;999</p>

                <a href="shop.php" class="b-link" style="text-decoration:none">
                  <span class="span">Explore Now</span>
					
				<i class="fa fa-arrow-right" aria-hidden="true" style="font-size:10px"></i>
                 
                </a>

                <div class="has-bg-image" style="background-image: url('./assets/img/collection-1.jpg')"></div>

              </div>
            </li>
			
			  <li>
              <div class="collection-card has-before hover:shine">

                <h2 class="card-title">What’s New?</h2>

                <p class="card-text">Get the glow</p>

                <a href="brand.php" class="b-link" style="text-decoration:none">
                  <span class="span">Discover Now</span>

                  <i class="fa fa-arrow-right" aria-hidden="true" style="font-size:10px"></i>
                </a>

                <div class="has-bg-image" style="background-image: url('./assets/img/collection-2.jpg')"></div>

              </div>
            </li>

            <li>
              <div class="collection-card has-before hover:shine">

                <h2 class="card-title">Glow Up Instantly</h2>

                <p class="card-text">Starting at <i class="fa fa-inr" aria-hidden="true" style="font-size:15px"></i> 1199</p>

                <a href="skin.php" class="b-link" style="text-decoration:none">
                  <span class="span">Explore Now</span>

                <i class="fa fa-arrow-right" aria-hidden="true" style="font-size:10px"></i>
                </a>

                <div class="has-bg-image" style="background-image: url('./assets/img/collection-3.jpg')"></div>

              </div>
            </li>

		</ul>
		</section>
        
		
        <!-- Start product section -->
        <?php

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
}        /* Product Card */
      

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

    <section class="product__section section--padding">
        <div class="container">
            <div class="section__heading text-center mb-40">
                <h2 class="section__heading--maintitle">Skin Care Bestseller</h2>
            </div>

            <div class="product-container" id="productContainer">
                <!-- Repeat product cards as needed -->
                
					<?php while ($row = mysqli_fetch_array($data)) {
						$isWishlisted = in_array($row['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
						$extraImages = json_decode($row['extra_images']);
						$productShades = $shades[$row['pid']] ?? [];
						$mainImage = $laravelBaseUrl . $row['image'];
						$hoverImage = (!empty($extraImages) && !empty($extraImages[0])) ? $laravelBaseUrl . $extraImages[0] : $mainImage;
						?>
						
							
                    <div class="product-card" style="flex: 0 0 calc(25% - 15px);">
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

<section class="product__section section--padding">
        <div class="container">
            <div class="section__heading text-center mb-40">
                <h2 class="section__heading--maintitle">Makeup Bestseller</h2>
            </div>

            <div class="product-container" id="productContainer">
                <!-- Repeat product cards as needed -->
                <?php while ($row = mysqli_fetch_array($data1)) {
						$isWishlisted = in_array($row['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
						$extraImages = json_decode($row['extra_images']);
						$productShades = $shades[$row['pid']] ?? [];
						$mainImage = $laravelBaseUrl . $row['image'];
						$hoverImage = (!empty($extraImages) && !empty($extraImages[0])) ? $laravelBaseUrl . $extraImages[0] : $mainImage;
						?>
						
							
                    <div class="product-card" style="flex: 0 0 calc(25% - 15px);">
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

    <script>
        // Scroll Functions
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

        const shadeSelector = document.getElementById('shadeSelector');
        const shadeGrid = document.getElementById('shadeGrid');
        const selectedShadeName = document.getElementById('selectedShadeName');

        let selectedProductId = null;
        let selectedShadeId = null;

        function openShadeModal(productId, event) {
            event.preventDefault(); // Prevent form submission
            selectedProductId = productId;

            // Fetch shades for the selected product using AJAX
            $.ajax({
                type: "POST",
                url: "fetch_shades.php", // File to fetch shades
                data: { product_id: productId },
                success: function (response) {
                    try {
                        const productShades = JSON.parse(response);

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

        setTimeout(function() {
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

// Add to Cart Functionality

// Wishlist Functionality
document.querySelector('.quickview-wishlist-btn').addEventListener('click', function() {
    let productId = document.querySelector('#quickview-product-title').getAttribute('data-id');

    $.ajax({
        url: 'wishlist_action.php',
        type: 'POST',
        data: { pid: productId },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'not_logged_in') {
                window.location.href = 'login.php';
            } else {
                let wishlistBtn = document.querySelector('.quickview-wishlist-btn i');
                if (response.status === 'bookmarked') {
                    wishlistBtn.classList.remove('far', 'fa-heart');
                    wishlistBtn.classList.add('fas', 'fa-heart');
                    wishlistBtn.style.color = 'red';
                } else if (response.status === 'unbookmarked') {
                    wishlistBtn.classList.remove('fas', 'fa-heart');
                    wishlistBtn.classList.add('far', 'fa-heart');
                    wishlistBtn.style.color = '';
                }
                showFooterAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error: " + error);
        }
    });
});

// Show Footer Alert


</script>

        
    
        </section>
        <!-- End product section -->
		    
		

			
		<br><br><br><br>
	
	<section class="section feature" aria-label="feature" >
        <div class="container">

          <h2 class="h2-large section-title">Why Shop with Glowing?</h2>

          <ul class="flex-list">

            <li class="flex-item">
              <div class="feature-card">

                <img src="./assets/img/feature-1.jpg" width="204" height="236" loading="lazy" alt="Guaranteed PURE"
                  class="card-icon">

                <h3 class="h3 card-title">Guaranteed PURE</h3>

                <p class="card-text">
                  All Grace formulations adhere to strict purity standards and will never contain harsh or toxic
                  ingredients
                </p>

              </div>
            </li>

            <li class="flex-item">
              <div class="feature-card">

                <img src="./assets/img/feature-2.jpg" width="204" height="236" loading="lazy"
                  alt="Completely Cruelty-Free" class="card-icon">

                <h3 class="h3 card-title">Completely Cruelty-Free</h3>

                <p class="card-text">
				  Buying cruelty-free products is important to avoid animal cruelty, help protect animals and support animal welfare.
                </p>

              </div>
            </li>

            <li class="flex-item">
              <div class="feature-card">

                <img src="./assets/img/feature-3.jpg" width="204" height="236" loading="lazy"
                  alt="Ingredient Sourcing" class="card-icon">

                <h3 class="h3 card-title">Ingredient Sourcing</h3>

                <p class="card-text">
                  We source all our natural ingredients in ways that respect and benefit growers and their communities.
                </p>

              </div>
            </li>

          </ul>

        </div>
      </section>
	  
	  <!-- 
        - #BANNER
      -->
		<br><br><br>
      
		
        </section>
        
	  <section class="section banner" aria-label="banner" >
        <div class="container">

          <ul class="banner-list">

            <li>
              <div class="banner-card banner-card-1 has-before hover:shine" >

                <p class="card-subtitle"style="color:white">New Collection</p>

                <h2 class="h2 card-title" style="color:white">Discover Our Autumn Skincare</h2>

                <a href="shop.php" class="primary__btn slider__btn" style="text-decoration:none">Explore More</a>

                <div class="has-bg-image" style="background-image: url('./assets/img/12.jpg')"></div>

              </div>
            </li>

            <li>
              <div class="banner-card banner-card-2 has-before hover:shine">

                <h2 class="h2 card-title">10% Discount On Every Product</h2>

                <p class="card-text">
                  Inhance Your Beauty With Our Product
                </p>

                <a href="shop.php" class="primary__btn slider__btn" style="text-decoration:none">Shop</a>

                <div class="has-bg-image" style="background-image: url('./assets/img/hero-banner-2.jpg')"></div>

              </div>
            </li>

          </ul>

        </div>
      </section>
		<!--End feature section -->
	
	  <br><br><br>
	 
	  
  </main>
  
     <!-- Start News letter popup -->
  
    <!-- End News letter popup -->
<?php
	include 'footer.php';
?>