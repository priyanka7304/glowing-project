
<style>
.cart-alert {
    position: fixed;
    bottom: -100px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #28a745;
    color: white;
    padding: 12px 20px;
    font-size: 16px;
    display: flex;
    align-items: center;	
    
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: bottom 0.5s ease-in-out, opacity 0.5s ease-in-out;
    z-index: 9999;
    opacity: 0.95;
    width: 25%;
    max-width: 450px; /* Thinner width */
    min-height: 50px;
}

/* Show Animation */
.cart-alert.show {
    bottom: 20px;
    opacity: 1;
}

/* Text Styling */
.cart-alert p {
    margin: 0;
    text-align: center;
}

/* Progress Bar */
.cart-alert .progress-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: #fff;
    animation: progress 3s linear forwards;
}

/* Progress Bar Animation */
@keyframes progress {
    from {
        width: 100%;
    }
    to {
        width: 0%;
    }
}

<!-- model -->	
.quickview-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 1rem;
}

.quickview-search-btn {
    padding: 0.5rem;
    border: 1px solid #e5e7eb;
    background: white;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: background-color 0.2s;
}

.quickview-search-btn:hover {
    background-color: #f3f4f6;
}

.quickview-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
}

.quickview-modal-content {
    position: relative;
    background-color: white;
    width: 90vw;
    max-width: 1200px;
    margin: 2vh auto;
    border-radius: 1rem;
    max-height: 90vh;
    overflow: hidden;
}

.quickview-modal-body {
    display: flex;
    flex-direction: column;
}

@media (min-width: 768px) {
    .quickview-modal-body {
        flex-direction: row;
    }
}

.quickview-modal-close {
    position: absolute;
    right: 1rem;
    top: 1rem;
    background: white;
    border: none;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 10;
}

.quickview-product-gallery {
    width: 100%;
    background: #f9fafb;
    padding: 2rem;
    position: relative;
}

@media (min-width: 768px) {
    .quickview-product-gallery {
        width: 66.666667%;
    }
}

.quickview-main-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 0.5rem;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    
    padding: 10px; /* Optional padding for better spacing */
    margin-bottom: 20px; /* Added space below the main image */
}

.quickview-main-image {
    max-width: 62%;
    height: auto;
    object-fit: contain;
}

@media (min-width: 768px) {
    .quickview-main-image-container {
        height: 470px;
    }
}

.quickview-main-image.zoomed {
    transform: scale(1.5);
}

.quickview-thumbnails {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    overflow-x: auto;
    padding-bottom: 0.5rem;
}

.quickview-thumbnail {
    width: 5rem;
    height: 5rem;
    border-radius: 0.5rem;
    overflow: hidden;
    border: 2px solid transparent;
    cursor: pointer;
    flex-shrink: 0;
}

.quickview-thumbnail.active {
    border-color: black;
}

.quickview-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.quickview-product-info {
    width: 100%;
    padding: 2rem;
    max-height: 90vh;
    overflow-y: auto;
}

@media (min-width: 768px) {
    .quickview-product-info {
        width: 33.333333%;
    }
}

.quickview-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    background: #f3f4f6;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.quickview-product-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.quickview-rating {
    color: #fbbf24;
    margin-bottom: 1rem;
}

.quickview-price {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.quickview-original-price {
    text-decoration: line-through;
    color: #6b7280;
    margin-left: 0.5rem;
}

.quickview-shipping-info {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
}

.quickview-description {
    color: #4b5563;
    margin-bottom: 1.5rem;
    line-height: 1.5;
}

.quickview-form-group {
    margin-bottom: 1rem;
}

.quickview-form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.quickview-form-select {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background: white;
    margin-bottom: 1rem;
}

.quickview-quantity-input {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.quickview-quantity-btn {
    padding: 0.5rem;
    border: 1px solid #e5e7eb;
    background: white;
    border-radius: 0.5rem;
    cursor: pointer;
}

.quickview-quantity-display {
    width: 3rem;
    text-align: center;
}

.quickview-action-buttons {
    display: flex;
    gap: 1rem;
    background: white;
    padding: 1rem 0;
    position: relative;
}

.quickview-add-to-cart {
    flex: 1;
    padding: 0.75rem;
    background: black;
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: background-color 0.2s;
}

.quickview-add-to-cart:hover {
    background: #1f2937;
}

.quickview-wishlist-btn {
    padding: 0.75rem;
    border: 1px solid #e5e7eb;
    background: white;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: background-color 0.2s;
}

.quickview-wishlist-btn:hover {
    background: #f3f4f6;
}

.quickview-product-info::-webkit-scrollbar,
.quickview-thumbnails::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.quickview-product-info::-webkit-scrollbar-track,
.quickview-thumbnails::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.quickview-product-info::-webkit-scrollbar-thumb,
.quickview-thumbnails::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.quickview-product-info::-webkit-scrollbar-thumb:hover,
.quickview-thumbnails::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Firefox scrollbar styling */
.quickview-product-info,
.quickview-thumbnails {
    scrollbar-width: thin;
    scrollbar-color: #888 #f1f1f1;
}
		 
</style>

<div id="quickview-productModal" class="quickview-modal"> 
    <div class="quickview-modal-content">
        <button class="quickview-modal-close" onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="quickview-modal-body">                
            <div class="quickview-product-gallery">
                <div class="quickview-main-image-container" onmouseenter="enableZoom()" onmouseleave="disableZoom()" onmousemove="handleZoom(event)">
                    <img id="quickview-mainImage" src="" alt="Product" class="quickview-main-image">
                </div>
				<div class="quickview-thumbnails">
                        <div class="quickview-thumbnail active" onclick="changeImage(this, '24.jpg')">
                            <img src="24.jpg" alt="Thumbnail 1">
                        </div>
                        <div class="quickview-thumbnail" onclick="changeImage(this, 'a4.jpg')">
                            <img src="a4.jpg" alt="Thumbnail 2">
                        </div>
                        <div class="quickview-thumbnail" onclick="changeImage(this, '51c57d52.png')">
                            <img src="51c57d52.png" alt="Thumbnail 3">
                        </div>
                    </div>
            </div>	
            
            <div class="quickview-product-info">                
                    <h2 class="product-title" id="quickview-product-title"></h2><br>
					
                    <!--<div class="quickview-rating" >
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span>(126 reviews)</span>
                    </div>-->
					<div class="price">
                    <span id="quickview-price" style="font-size:18px"></span>
                    <span class="price" id="quickview-original-price" style="font-size:11px"></span>
                </div>
                    <hr>
                
                <p class="quickview-description" id="quickview-description"></p><hr>
                
                
            </div>
        </div>
    </div>
</div>

<div id="cartAlert" class="cart-alert">&nbsp;&nbsp;&nbsp;
    <p id="cartAlertMessage" style="color:white;text-align:left">Product added to cart successfully!</p>
    <div class="progress-bar"></div> 
</div>
    <!-- Start footer section -->
    <footer class="footer__section" style="background-color:ghostwhite;" >
        <div class="container">
            <div class="main__footer section--padding">
                <div class="row ">
                    <div class="col-lg-4 col-md-8">
                        <div class="footer__widget">
                            
                            <div class="footer__widget--inner">
                                <div class="footer__logo">
                                    <a class="footer__logo--link" href="index.php">
                                        <img class="footer__logo--img" src="assets/img/logo.png" alt="logo-img" style="width: 55%;">
                                    </a>
                                </div><br>
                                <p class="footer__widget--desc">Glowing is a premium cosmetics brand dedicated to enhancing natural beauty with high-quality . Our collection blends innovation and elegance to bring you radiant, long-lasting beauty. ✨</p>
                                <ul class="footer__widget--info">
                                    <li class="footer__widget--info_list">
                                        <svg class="footer__widget--info__icon" width="20" height="23" viewBox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18.3334 10.1666C18.3334 14.769 10.0001 20.9999 10.0001 20.9999C10.0001 20.9999 1.66675 14.769 1.66675 10.1666C1.66675 5.56421 5.39771 1.83325 10.0001 1.83325C14.6025 1.83325 18.3334 5.56421 18.3334 10.1666Z" stroke="currentColor" stroke-width="2"></path>
                                        <ellipse cx="10.0001" cy="10.1667" rx="2.5" ry="2.5" stroke="currentColor" stroke-width="2"></ellipse>
                                        </svg>
                                        <span class="footer__widget--info__text">Pal,Surat,395009</span>
                                    </li>
                                    <li class="footer__widget--info_list">
                                        <svg class="footer__widget--info__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.31 1.52371L18.6133 2.11296C18.6133 2.11296 19.2026 7.41627 13.31 13.3088C7.41748 19.2014 2.11303 18.6133 2.11303 18.6133L1.52377 13.31L5.64971 10.9529L7.71153 13.0148C7.71153 13.0148 9.18467 12.7201 10.9524 10.9524C12.7202 9.18461 13.0148 7.71147 13.0148 7.71147L10.953 5.64965L13.31 1.52371Z" stroke="currentColor" stroke-width="2"></path>
                                        </svg>
                                        <a class="footer__widget--info__text" >7043725200</a>
                                    </li>
                                    <li class="footer__widget--info_list">                                     
                                        <svg class="footer__widget--info__icon" width="24" height="20" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2.00006 3.33325H22.0001V17.4999H2.00006V3.33325Z" stroke="currentColor" stroke-width="2"></path>
                                            <path d="M3.2655 3.33325H20.7871L12 12.4999L3.2655 3.33325Z" stroke="currentColor" stroke-width="2"></path>
                                        </svg>    
                                        <a class="footer__widget--info__text" href="mailto:example@example.com">glowing1707@gmail.com</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
					
					<div class="col-lg-2 col-md-4">
                      <div class="footer__widget">
                            <h2 class="footer__widget--title ">Our Categories <button class="footer__widget--button" aria-label="footer widget button"></button>
                                <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                   
                                </svg>
                            </h2>
                            <ul class="footer__widget--menu footer__widget--inner">
										<?php

										// Fetch all categories that are 'Approved'
										$categoryQuery = "SELECT * FROM category WHERE status = 'Approved'";
										$data=mysqli_query($conn, $categoryQuery);
										while($row1 = mysqli_fetch_array($data)){
										?>
                                
									<li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="shop.php"><?php echo $row1['name'] ?></a></li>
										<?php } ?>

                            </ul>
                        </div>  
                    </div>
					
                    <div class="col-lg-2 col-md-4">
                        <div class="footer__widget">
                            <h2 class="footer__widget--title ">Our Offer <button class="footer__widget--button" aria-label="footer widget button"></button>
                                <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                   
                                </svg>
                            </h2>
                            <ul class="footer__widget--menu footer__widget--inner">
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="faq.php">Contact Us</a></li>
                                
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="seller.php">Sell on Glowing</a></li>

                            </ul>
                        </div>
                    </div>
					
                    <div class="col-lg-2 col-md-5">
                        <div class="footer__widget">
                            <h2 class="footer__widget--title ">Quick Links <button class="footer__widget--button" aria-label="footer widget button"></button>
                                <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                    <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                                </svg>
                            </h2>
                            <ul class="footer__widget--menu footer__widget--inner">
                                
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="user.php">My Account</a></li>
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="login.php">Login</a></li>
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="login.php">Register</a></li>
                                
                            </ul>
                        </div>
                    </div>
             
					
					<div class="col-lg-2 col-md-4">
                      <div class="footer__widget">
                            <h2 class="footer__widget--title ">MORE TO EXPLORE <button class="footer__widget--button" aria-label="footer widget button"></button>
                                <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                   
                                </svg>
                            </h2>
                            <ul class="footer__widget--menu footer__widget--inner">
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="makeup_tryon.php">Makeup Try-On</a></li>
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="haircolor_tryon.php">Haircolor Try-On</a></li>
                                <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="compare.php">Comapare Products</a></li>
								<li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="wishlist.php">Glowlist</a></li>	
                            </ul>
                        </div>  
                    </div>
					
                </div>
            </div>
            
        </div>
        <div class="footer__bottom">
            <div class="container">
                <div class="footer__bottom--inenr d-flex justify-content-between align-items-center">
                </div>
            </div>
        </div>
    </footer>
<script type="text/javascript">
		window.ymConfig = {
    "bot": "x1742988148112",
    "host": "https://r0.cloud.yellow.ai",
    "branding": false
};
      window.ymConfig = {"bot":"x1742988148112","host":"https://r0.cloud.yellow.ai"};
    (function() {
        var w = window,
            ic = w.YellowMessenger;
        if ("function" === typeof ic) ic("reattach_activator"), ic("update", ymConfig);
        else {
            var d = document,
                i = function() {
                    i.c(arguments)
                };
            function l() {
                var e = d.createElement("script");
                e.type = "text/javascript", e.async = !0, e.src = "https://cdn.yellowmessenger.com/plugin/widget-v2/latest/dist/main.min.js";
                var t = d.getElementsByTagName("script")[0];
                t.parentNode.insertBefore(e, t)
            }
            i.q = [], i.c = function(e) {
                i.q.push(e)
            }, w.YellowMessenger = i, w.attachEvent ? w.attachEvent("onload", l) : w.addEventListener("load", l, !1)}
    })();
    </script>
    <!-- Scroll top bar -->
    <button id="scroll__top" style="margin-bottom: 40px;"><svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M112 244l144-144 144 144M256 120v292"/></svg></button>
    
   <!-- All Script JS Plugins here  -->
   <script src="assets/js/vendor/popper.js" defer="defer"></script>
   <script src="assets/js/vendor/bootstrap.min.js" defer="defer"></script>
   <script src="assets/js/plugins/swiper-bundle.min.js"></script>
   <script src="assets/js/plugins/glightbox.min.js"></script>

  <!-- Customscript js -->
  <script src="assets/js/script.js"></script>
  <style>
  .footer-alert {
    background-color: #4CAF50; /* Green background for success */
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
    min-width: 250px;
    max-width: 400px;
    z-index: 9999;
    font-size: 16px;
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

/* Progress Bar Animation */
.footer-alert .progress-bar {
    height: 4px;
    background-color: white;
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    animation: progress 2s linear forwards; /* Match alert duration (2 seconds) */
}

/* Progress Bar Animation Keyframes */
@keyframes progress {
    0% {
        width: 100%;
    }
    100% {
        width: 0%;
    }
}

/* Fade out the alert after 2 seconds */
.footer-alert.fade-out {
    opacity: 0;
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
                .product-name {
            font-size: 15px;
            font-weight: bold;
            color: #333;
            margin-bottom: 2px;
        }
		.product-category{
			   font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 2px;
		}

        .product-price {
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 17px;
        }

        .product-price .price {
            color: #e63946;
            font-weight: bold;
        }

        .product-price .original-price {
            text-decoration: line-through;
            color: #888;
            font-size: 12px;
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
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
        }

        .pagination a {
            padding: 10px 15px;
            background-color: #f1f1f1;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.3s;
        }

        .pagination a.active {
            background-color: #000;
            color: #fff;
        }

        .pagination a:hover {
            background-color: #ddd;
        }
        /* Sidebar Filters */
        .sidebar {
            width: 450px;
            background-color: #fff;
            padding: 20px;
            border-right: 1px solid #ddd;
        }

        .sidebar-title1 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #000;
            text-transform: uppercase;
            font-weight: bold;
        }

        .sidebar-title {
            font-size: 14px;
            margin-bottom: 15px;
            color: #000;
            text-transform: uppercase;
            font-weight: bold;
        }

        .filter-group {
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 15px;
        }

        .filter-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            padding: 8px 0;
        }

        .filter-options {
            margin-left: 20px;
            display: none;
        }

        .filter-options label {
            display: block;
            font-size: 13px;
            padding: 5px 0;
        }

        .toggle-indicator {
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

.breadcrumb__content--menu__items::before {
    position: absolute;
    content: "";
    width: 1px;
    height: 25px;
    background: white;
    right: 0;
    top: 4px;
    border-radius: 5px;
    -webkit-transform: rotate(30deg);
    transform: rotate(30deg);
}

        .color-selection {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .color-option {
            display: flex;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 20px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .color-option:hover {
            border-color: #222;
            background: #f1f1f1;
        }

        .color-preview {
            width: 18px;
            height: 18px;
            display: inline-block;
            margin-right: 8px;
            border-radius: 50%;
            border: 1px solid #aaa;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
            padding: 5px 0;
        }

        .checkbox-group input {
            margin-right: 10px;
            transform: scale(1.2);
            cursor: pointer;
        }
.sidebar-title1 {
  display: flex;
  align-items: center;
}

.filter-image {
  margin-left: 10px; /* Space between text and image */
  width: 9%; /* Adjust as needed */
} 

  </style>
  
  <script>
  
 
document.addEventListener('DOMContentLoaded', function() {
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

    function updateCart() {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'cart_action.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);

                if (response.status === 'error' && response.message === 'User not logged in') {
                    window.location.href = 'login.php';
                    return;
                }

                document.querySelector('.minicart__product').innerHTML = response.cartContent;
                document.querySelector('.b-badge').textContent = response.distinctProductCount;
                document.querySelector('.minicart__amount_list span b').textContent = "$" + response.totalPrice;
            }
        };

        xhr.send();
    }

    document.addEventListener('click', function(event) {
        var target = event.target;

        if (target.matches('#add')) {
            event.preventDefault();
            var id = target.closest('form').querySelector('input[name="hiddenid"]').value;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'cart_action.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);

                    if (response.status === 'error' && response.message === 'User not logged in') {
                        window.location.href = 'login.php';
                        return;
                    }

                    updateCart();
                    showCartAlert('✅ Product added to cart!');
                }
            };

            xhr.send(`action=add&id=${id}`);
        }

        if (target.matches('.minicart__product--remove')) {
            event.preventDefault();
            var id = target.getAttribute('data-id');

            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'cart_action.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    updateCart();
                    showCartAlert('❌ Product removed from cart!');
                }
            };

            xhr.send(`action=remove&id=${id}`);
        }
    });
});





        const container = document.getElementById("productContainer");

        function scrollLeft() {
            container.scrollBy({ left: -container.clientWidth, behavior: "smooth" });
        }

        function scrollRight() {
            container.scrollBy({ left: container.clientWidth, behavior: "smooth" });
        }
		
		
	  $(document).on("click", ".compare-btn", function () {
    let productId = $(this).data("id");

    $.post("compare_action.php", { action: "add", product_id: productId }, function (response) {
        let data = JSON.parse(response);

        if (data.success) {
            showFooterAlertc(data.message, true);

            // Redirect only if two products are added
            if (data.compare_count === 2) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 2000); // Wait for alert to disappear before redirecting
            }
        } else {
            showFooterAlert(data.message, false);
        }
    });
});

$(document).on("click", ".remove-compare", function () {
    let productId = $(this).data("id");

    $.post("compare_action.php", { action: "remove", product_id: productId }, function (response) {
        let data = JSON.parse(response);
        if (data.success) {
            showFooterAlert("Product removed from comparison", false);
            setTimeout(() => {
                location.reload();
            }, 2000);
        }
    });
});

$(document).ready(function() {
    $('.wishlist-icon').click(function() {
        var icon = $(this);
        var pid = icon.data('id');

        $.ajax({
            url: 'wishlist_action.php',
            type: 'POST',
            data: { pid: pid },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'not_logged_in') {
                    window.location.href = 'login.php'; // Redirect without showing alert
                } else {
                    if (response.status === 'bookmarked') {
                        icon.removeClass('far fa-heart').addClass('fas fa-heart').css('color', 'red');
                    } else if (response.status === 'unbookmarked') {
                        icon.removeClass('fas fa-heart').addClass('far fa-heart').css('color', '');
                    }
                    showFooterAlert(response.message); // Show alert only if user is logged in
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX Error: " + error); // Debugging purpose
            }
        });
    });
});


    // Wishlist functionality with Footer Alert and Icon Color Change
    // Function to Show Footer Alert with Progress Bar
    function showFooterAlert(message) {
        // Check if an alert already exists, remove it first
        $(".footer-alert").remove();

        // Create footer alert element
        const footerAlert = document.createElement("div");
        footerAlert.classList.add("footer-alert");
        footerAlert.style.backgroundColor = "#4CAF50"; // Green for success
        footerAlert.innerHTML = `<span>${message}</span>`;

        // Create progress bar
        const progressBar = document.createElement("div");
        progressBar.classList.add("progress-bar");
        footerAlert.appendChild(progressBar);

        // Append the footer alert to the body
        document.body.appendChild(footerAlert);

        // Remove alert after 2 seconds (same as the progress bar duration)
        setTimeout(() => {
            footerAlert.classList.add("fade-out"); // Fade out the alert
            setTimeout(() => {
                footerAlert.remove(); // Remove the alert element from the DOM
            }, 500); // Wait for the fade-out transition to complete
        }, 2000); // Show alert for 2 seconds
    }

   
   // Function to Show Footer Alert with Progress Bar
function showFooterAlertc(message, success = true) {
    // Check if an alert already exists, remove it first
    $(".footer-alert").remove();

    // Create footer alert element
    const footerAlert = document.createElement("div");
    footerAlert.classList.add("footer-alert");
    footerAlert.style.backgroundColor = success ? "#4CAF50" : "#f44336"; // Green for success, Red for error
    footerAlert.innerHTML = `<span>${message}</span>`;

    // Create progress bar
    const progressBar = document.createElement("div");
    progressBar.classList.add("progress-bar");
    footerAlert.appendChild(progressBar);

    // Append the footer alert to the body
    document.body.appendChild(footerAlert);

    // Remove alert after 2 seconds (same as the progress bar duration)
    setTimeout(() => {
        footerAlert.classList.add("fade-out"); // Fade out the alert
        setTimeout(() => {
            footerAlert.remove(); // Remove the alert element from the DOM
        }, 500); // Wait for the fade-out transition to complete
    }, 2000); // Show alert for 2 seconds
}
 

let quantity = 1;
const modal = document.getElementById('quickview-productModal');
const mainImage = document.getElementById('quickview-mainImage');

function openModal(productId) {
    console.log("Opening modal for product ID:", productId);

    $.ajax({
        url: 'quick_view.php',
        type: 'POST',
        data: { id: productId },
        dataType: 'json',
        success: function(response) {
            console.log("AJAX Response:", response);
            if (response.error) {
                console.log("Error:", response.error);
            } else {
                populateQuickView(response);
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error:", error);
            console.log("Response Text:", xhr.responseText);
        }
    });
}

function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Quantity Update

 function enableZoom() {
            mainImage.classList.add('zoomed');
        }

        function disableZoom() {
            mainImage.classList.remove('zoomed');
            mainImage.style.transformOrigin = 'center';
        }

        function handleZoom(e) {
            const { left, top, width, height } = e.target.getBoundingClientRect();
            const x = ((e.clientX - left) / width) * 100;
            const y = ((e.clientY - top) / height) * 100;
            mainImage.style.transformOrigin = `${x}% ${y}%`;
        }

// Populate Quick View Modal
function populateQuickView(response) {
    console.log("Populating Quick View Modal with data:", response);

    let title = document.getElementById("quickview-product-title");
    let price = document.getElementById("quickview-price");
    let description = document.getElementById("quickview-description");
    /* let category = document.getElementById("quickview-product-title-category"); */
    let thumbnailsContainer = document.querySelector(".quickview-thumbnails");

    if (title) title.textContent = response.pname || "No Name";
    if (price) price.textContent = response.price ? "₹" + response.price : "Price not available";
    if (description) description.innerHTML = response.description || "No description available";

    let mainImageUrl = response.image ? `http://127.0.0.1:8000/storage/${response.image}` : "default.jpg";
    mainImage.src = mainImageUrl;

    // Clear existing thumbnails
    thumbnailsContainer.innerHTML = '';

    // Main Thumbnail
    let mainThumbnail = document.createElement('div');
    mainThumbnail.className = 'quickview-thumbnail active';
    mainThumbnail.onclick = () => changeImage(mainImageUrl);
    mainThumbnail.innerHTML = `<img src="${mainImageUrl}" alt="Main Image">`;
    thumbnailsContainer.appendChild(mainThumbnail);

    // Extra Images Thumbnails
    if (response.extra_images && response.extra_images.length > 0) {
        response.extra_images.forEach((img, index) => {
            let imageUrl = `http://127.0.0.1:8000/storage/${img}`;
            let thumbnail = document.createElement('div');
            thumbnail.className = 'quickview-thumbnail';
            thumbnail.onclick = () => changeImage(imageUrl);
            thumbnail.innerHTML = `<img src="${imageUrl}" alt="Thumbnail ${index + 1}">`;
            thumbnailsContainer.appendChild(thumbnail);
        });
    }
}

// Change Image Function
function changeImage(imageUrl) {
    mainImage.src = imageUrl;
    document.querySelectorAll('.quickview-thumbnail').forEach(thumb => thumb.classList.remove('active'));
    document.querySelector(`.quickview-thumbnail img[src='${imageUrl}']`).parentElement.classList.add('active');
}
</script>

</html>