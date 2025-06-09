<?php
	session_start();
	include 'conn.php';

// Query to fetch brand logos where the status is 'Approved'
$sql = "SELECT brand_id,brand_logo FROM brand_tbl WHERE status = 'Approved'";

// Execute the query
$result = mysqli_query($conn, $sql);


?>
<html lang="en">

<head>

	<meta charset="utf-8">
  <title>Glowing</title>
  <meta name="description" content="Morden Bootstrap HTML5 Template">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
    
   <!-- ======= All CSS Plugins here ======== -->
  <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css">
  <link rel="stylesheet" href="assets/css/plugins/glightbox.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@300;400;500;700;900&amp;family=Karma:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
  
  <!-- Plugin css -->
  <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">

  <!-- Custom Style CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	<style>
	 
	.flex-list {
	  display: flex;
	  flex-wrap: wrap;
	  justify-content: center;
	  align-items: center;
	  gap: 30px;
	}
	  .feature .section-title { margin-block-end: 60px; }

	  .feature .flex-list {
		gap: 100px;
		padding-inline: 50px;
	  }

  .feature .flex-item { max-width: calc(33.33% - 66.66px); }


	.feature { text-align: center; }

	.feature .section-title { margin-block-end: 40px; }

	.feature-card .card-icon {
	  width: 100px;
	  margin-inline: auto;
	}

	.feature-card .card-title { margin-block: 35px 15px; }

	.feature-card .card-text { font-size: var(--fs-7); }


	.header__mega--menu__wrapper{position:absolute;z-index:9;top:100%;left:10%;width:75%;margin:;margin-top:10px;padding:20px;list-style:none;-webkit-transition:var(--transition);transition:var(--transition);visibility:hidden;opacity:0;background-color:var(--body-background-color);-webkit-box-shadow:0 10px 20px rgba(0,0,0,.15);box-shadow:0 10px 20px rgba(0,0,0,.15);border-radius:10px}@media only screen and (min-width:1200px)
	@charset "UTF-8";:root{--primary-color:#000000;--secondary-color:#272727;--hover-color:#ED1D24;--yellow-color:#FF9800;--foreground-color:#000000;--foreground-sub-color:#98928E;--body-text-color:#000000;--text-white-color:#fff;--body-background-color:#fff;--bg-offwhite-color:#F5F7FF;--bg-gray-color:#F5F8FF;--bg-black-color:#000000;--bg-light-dark-color:#1a1818;--border-color:#EDEDED;--frank-ruhl-fonts:'Frank Ruhl Libre',serif;--karma-fonts:'Karma',serif;--body-font-size:1.5rem;--body-font-weight:400;--body-line-height:2.6rem;--headings-weight:700;--transition:all 0.3s ease 0s;--container-fluid-offset:12rem}
	[data-section] > * {
	  transform: translateY(100px);
	  opacity: 0;
	  transition: var(--transition-3);
	}

	:root {

	  /**
	   * colors
	   */

	  --white_30: hsl(0, 0%, 100%, 0.3);

	  /**
	   * gradient color
	   */

	  --gradient: linear-gradient(to right, transparent 50%, var(--white_30) 100%);



	  /**
	   * transition
	   */

	  --transition-1: 0.25s ease;
	  --transition-2: 0.5s ease;
	  --transition-3: 1s ease;
	  --cubic-in: cubic-bezier(0.51, 0.03, 0.64, 0.28);
	  --cubic-out: cubic-bezier(0.33, 0.85, 0.4, 0.96);

	}
	.conta { padding-inline: 15px; }

	.section { padding-block: var(--section-padding); }

	.has-bg-image {
	  background-repeat: no-repeat;
	  background-size: cover;
	  background-position: center;
	}


	.has-before,
	.has-after {
	  position: relative;
	  z-index: 1;
	}

	.has-before::before,
	.has-after::after {
	  content: "";
	  position: absolute;
	}

	.hover\:shine { overflow: hidden; }

	.hover\:shine .has-bg-image {
	  position: absolute;
	  top: 0;
	  right: 0;
	  bottom: 0;
	  left: 0;
	  z-index: -1;
	  transition: var(--transition-2);
	}

	.hover\:shine:is(:hover, :focus) .has-bg-image { transform: scale(1.15); }

	.hover\:shine::before {
	  top: 0;
	  left: -140%;
	  bottom: 0;
	  width: 100%;
	  background-image: var(--gradient);
	  transform: skewX(-25deg);
	  transition: var(--transition-2);
	  z-index: 1;
	}

	.hover\:shine:is(:hover, :focus-within)::before { animation: shine 1s ease forwards; }

	@keyframes shine {
	  0% { transform: skewX(-25deg) translateX(0); }
	  100% { transform: skewX(-25deg) translateX(250%); }
	}



	/*-----------------------------------*\
	  #COLLECTION
	\*-----------------------------------*/

	.collection { padding-block-start: 0; }

	.collection-list {
	  display: grid;
	  gap: 15px;
	}

	.collection-card {
	  background-color: var(--light-gray);
	  min-height: 400px;
	  padding: 40px;
	  padding-block-end: 30px;
	  display: flex;
	  flex-direction: column;
	}

	.collection-card .card-title { margin-block-end: 12px; }

	.collection-card .card-text {
	  color: var(--black);
	  font-size: var(--fs-6);
	  font-weight: var(--fw-600);
	  margin-block-end: auto;
	}


	  /**
	   * COLLECTION
	   */

	  .collection-list {
		grid-template-columns: repeat(3, 1fr);
		gap: 30px;
	  }

	/*-----------------------------------*\
	  #BANNER
	\*-----------------------------------*/

	.banner-list {
	  display: grid;
	  gap: 30px;
	}

	.banner-card {
	  min-height: 420px;
	  padding: 30px;
	}

	.banner-card .card-subtitle {
	  color: var(--black);
	  font-size: var(--fs-6);
	  font-weight: var(--fw-600);
	  text-transform: uppercase;
	  letter-spacing: 2px;
	}

	.banner-card :is(.card-subtitle, .card-title) { text-shadow: 0 0 2px var(--cultured-2); }

	.banner-card-1 .card-title { margin-block: 10px 30px; }

	.banner-card .card-text {
	  color: var(--black);
	  font-size: var(--fs-7);
	  margin-block: 10px 25px;
	}


  .banner-card-1 .card-title { max-width: 15ch; }

  .banner-list { grid-template-columns: 1fr 0.5fr; }

  .banner-list { grid-template-columns: 1fr 0.7fr; }

  .banner-card { padding: 50px; }

.offer .badge { font-weight: var(--fw-500); }

.badge {
  max-width: max-content;
  background-color: var(--hoockers-green);
  color: var(--white);
  font-weight: var(--fw-700);
  padding-inline: 12px;
  border-radius: var(--radius-3);
}
		.bg-main {
			background-color: var(--body-bg);
		}

		.special-product-img {
			width: 100%;
			padding-top: 100%;
			background-position: center;
			background-repeat: no-repeat;
			background-size: cover;
			margin-bottom: -250px;
		}

		.special-product {
			padding: 0 80px;
		}

		.special-product > * {
			margin-top: 30px;
		}

		.special-product > .special-product-img {
			margin-top: 80px;
		}

		.special-product > span {
			text-transform: uppercase;
		}

		.special-product > p {
			color: var(--text-gray);
		}

		.special-product > h2 {
			font-size: 3rem;
			text-transform: uppercase;
		}
	.section-special {
		margin: 0px 0 25px;
	}

	.bg-fixed {
		background-position: center;
		background-repeat: no-repeat;
		background-size: cover;
		background-attachment: fixed;
	}

  .minicart__product--items {
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
        }

        .minicart__thumb img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }

        .minicart__text {
            padding-left: 15px;
        }

        .quantity__box {
            display: flex;
            align-items: center;
            margin-right: 15px;
        }

        .quantity__box input {
            width: 40px;
            text-align: center;
            border: 1px solid #ccc;
            margin: 0 10px;
        }

        .quantity__value {
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            padding: 5px 10px;
            cursor: pointer;
        }

        .minicart__product--remove {
            background-color: #ff4c4c;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .minicart__amount_list {
            padding: 10px 0;
            font-size: 16px;
        }

        .minicart__button a {
            padding: 10px 20px;
            text-decoration: none;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            margin: 10px;
        }

        .minicart__button a:hover {
            background-color: #218838;
        }

	</Style>
	
</head>

<body>

	 
	 <div id="preloader">
        <div id="ctn-preloader" class="ctn-preloader">
            <div class="animation-preloader">
                <div class="spinner"></div>
                <div class="txt-loading">
                    <span data-text-preloader="G" class="letters-loading">
                        G
                    </span>
                    
                    <span data-text-preloader="L" class="letters-loading">
                        L
                    </span>
                    
                    <span data-text-preloader="O" class="letters-loading">
                        O
                    </span>
                    
                    <span data-text-preloader="W" class="letters-loading">
                        W
                    </span>
                    
                    <span data-text-preloader="I" class="letters-loading">
                        I
                    </span>
                    
                    <span data-text-preloader="N" class="letters-loading">
                        N
                    </span>
                    
                    <span data-text-preloader="G" class="letters-loading">
                        G
                    </span>
                </div>
            </div>	
            <div class="loader-section section-left"></div>
            <div class="loader-section section-right"></div>
        </div>
    </div>
    
    <!--    --primary-color: #000000;
    --secondary-color: #5d5d5d; Start header area -->
    <header class="header__section">
        <div class="header__topbar bg__primary">
            <div class="container">
                <div class="header__topbar--inner text-center">
                    <p class="header__info--text text-white">Spin & Win: Unlock Your Exclusive Discount at Checkout!</p>
                </div>
            </div>
        </div>
        <div class="main__header position__relative header__sticky">
            <div class="container">
                <div class="main__header--inner d-flex justify-content-between align-items-center">
                    <div class="offcanvas__header--menu__open ">
                        <a class="offcanvas__header--menu__open--btn" href="javascript:void(0)" data-offcanvas>
                            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon offcanvas__header--menu__open--svg" viewBox="0 0 512 512">
							<path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M80 160h352M80 256h352M80 352h352"/></svg>
                            <span class="visually-hidden"></span>
                        </a>
                    </div>
                    <div class="main__logo">
                        <h1 class="main__logo--title"><a class="main__logo--link" href="index.php">
                            <img class="main__logo--img" src="assets/img/logo.png" alt="logo-img" style="width:45%;margin-left: -22%;">
                        </a></h1>
                    </div>
                    <div class="header__menu d-none d-lg-block">
                        <nav class="header__menu--navigation">
                            <ul class="header__menu--wrapper d-flex" style="margin-left: -30%;">
                                <li class="header__menu--items">
                                    <a class="header__menu--link" href="index.php">Home </a>	
                                </li>
								
								
								<?php
include 'conn.php';

// Fetch all categories that are 'Approved'
$categoryQuery = "SELECT * FROM category WHERE status = 'Approved'";
$categories = $conn->query($categoryQuery);
?>

<li class="header__menu--items mega__menu--items">
    <a class="header__menu--link" href="shop.php">Shop all</a>

    <div class="header__mega--menu__wrapper">
        <ul class="header__mega--menu d-flex">

            <?php while ($category = $categories->fetch_assoc()) : ?>
                <li class="header__mega--menu__li">
                    <ul class="header__mega--sub__menu">
                        <li class="header__mega--sub__menu_li">
                            <a class="header__mega--sub__menu--title"><b><?php echo $category['name']; ?></b></a>
                        </li><br>

                        <?php
                        // Fetch subcategories for this category
                        $cat_id = $category['cat_id'];
                        $subCategoryQuery = "SELECT * FROM sub_category WHERE cat_id = $cat_id AND status = 'Approved'";
                        $subCategories = $conn->query($subCategoryQuery);

                        while ($subCategory = $subCategories->fetch_assoc()) :
                        ?>
                            <li class="header__mega--sub__menu_li">
                                <a class="header__mega--sub__menu--title" href="shop.php?subcat_id=<?php echo $subCategory['subcat_id']; ?>">
                                    <?php echo $subCategory['name']; ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </li>
            <?php endwhile; ?>

            

        </ul>
    </div>
</li>
                 
<li class="header__menu--items mega__menu--items">
    <a class="header__menu--link" href="brand.php">Brand</a>
    <div class="header__mega--menu__wrapper" style="width: 70%; left: 15%; height: auto; padding: 20px;">
        <div class="container-fluid">
            <div class="row justify-content-center"> 
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="col-3 col-md-2 col-sm-4 text-center p-3">'; // Responsive grid
                        echo '<a href="brand.php?brand_id=' . $row['brand_id'] . '">';
                        echo '<img class="brand-logo" src="http://127.0.0.1:8000/storage/' . $row['brand_logo'] . '" alt="Brand Logo">';
                        echo '</a>';
                        echo '</div>'; // Close col div
                    }
                } else {
                    echo '<p class="text-center">No brands available</p>';
                }
                ?>
            </div> <!-- Close row -->
        </div> <!-- Close container-fluid -->
    </div>
</li>
<style>
.brand-logo {
    width: 100px; /* Adjust size */
    height: 100px;
    object-fit: contain; /* Prevent stretching */
    display: block;
    margin: 0 auto;
}

.header__mega--menu__wrapper {
    background: #fff;
    border-radius: 10px; /* Smooth edges */
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    overflow: hidden; /* Prevents overflow issues */
}

@media (max-width: 768px) {
    .col-3 {
        flex: 0 0 33.333%;
        max-width: 33.333%;
    }
}

@media (max-width: 576px) {
    .col-3 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}
</style>
                                
       <!--<ul class="header__mega--menu d-flex">
            <li class="header__mega--menu__li banner__child">-->
                                 <li class="header__menu--items mega__menu--items">
                                    <a class="header__menu--link" >Try on</a> 
									
									<div class="header__mega--menu__wrapper" Style="width:75%;left:15%;height:300%;">	
										<ul class="header__mega--menu">
                                            
											
											
											<li class="header__mega--menu__li">
                                                <ul class="header__mega--sub__menu">
                                                </ul>
                                            </li>

											
											<li class="header__mega--menu__li">
                                                <ul class="header__mega--sub__menu">
                                                    <li class="header__mega--sub__menu_li"><a class="header__mega--sub__menu--title"><b>Makeup Tools</b></a></li><br><br>
													<li class="header__mega--sub__menu_li"><a class="header__mega--sub__menu--title" href="makeup_tryon.php">Virtual Makeup TryOn</a></li>
                                                </ul>
                                            </li>
											
											<li class="header__mega--menu__li">
                                                <ul class="header__mega--sub__menu">
                                                </ul>
                                            </li>
											
											<li class="header__mega--menu__li">
                                                <ul class="header__mega--sub__menu">
                                                    <li class="header__mega--sub__menu_li"><a class="header__mega--sub__menu--title"><b>Hair color Tools</b></a></li><br><br>
													<li class="header__mega--sub__menu_li"><a class="header__mega--sub__menu--title" href="haircolor_tryon.php">virtual Haircolor TryOn</a></li>
                                                </ul>

                                            </li>
											
									</div>
                                </li>
								
                                <li class="header__menu--items">
                                    <a class="header__menu--link" href="faq.php">Contact Us</a>  
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <div class="header__account">
                        <ul class="header__account--wrapper d-flex align-items-center">
                            <li class="header__account--items  header__account--search__items d-none d-lg-block">
                                <a class="header__account--btn search__open--btn" href="javascript:void(0)" data-offcanvas>
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16 16L11 11M12.6667 6.83333C12.6667 7.59938 12.5158 8.35792 12.2226 9.06565C11.9295 9.77339 11.4998 10.4164 10.9581 10.9581C10.4164 11.4998 9.77339 11.9295 9.06565 12.2226C8.35792 12.5158 7.59938 12.6667 6.83333 12.6667C6.06729 12.6667 5.30875 12.5158 4.60101 12.2226C3.89328 11.9295 3.25022 11.4998 2.70854 10.9581C2.16687 10.4164 1.73719 9.77339 1.44404 9.06565C1.15088 8.35792 1 7.59938 1 6.83333C1 5.28624 1.61458 3.80251 2.70854 2.70854C3.80251 1.61458 5.28624 1 6.83333 1C8.38043 1 9.86416 1.61458 10.9581 2.70854C12.0521 3.80251 12.6667 5.28624 12.6667 6.83333Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="visually-hidden">Search</span>  
                                </a>
                            </li>
							
						<?php if(!isset($_SESSION['user_id'])){?>	
                            <li class="header__account--items">
                                <a class="header__account--btn d-sm-2-none" href="login.php">
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2.09836 2.28681C1.75014 2.69477 1.47391 3.1791 1.28545 3.71213C1.097 4.24516 1 4.81646 1 5.39341C1 5.97036 1.097 6.54167 1.28545 7.0747C1.47391 7.60773 1.75014 8.09206 2.09836 8.50002L8.50001 16L14.9016 8.50002C15.6049 7.6761 16 6.55862 16 5.39341C16 4.22821 15.6049 3.11073 14.9016 2.28681C14.1984 1.46289 13.2446 1.00001 12.25 1.00001C11.2554 1.00001 10.3016 1.46289 9.59833 2.28681L8.50001 3.57358L7.40168 2.28681C7.05346 1.87884 6.64006 1.55522 6.18509 1.33443C5.73011 1.11364 5.24248 1 4.75002 1C4.25756 1 3.76992 1.11364 3.31495 1.33443C2.85998 1.55522 2.44658 1.87884 2.09836 2.28681V2.28681Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="visually-hidden">Wishlist</span> 
                                </a>
                            </li>
						<?php } else {  ?>
							<li class="header__account--items">
                                <a class="header__account--btn d-sm-2-none" href="wishlist.php">
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2.09836 2.28681C1.75014 2.69477 1.47391 3.1791 1.28545 3.71213C1.097 4.24516 1 4.81646 1 5.39341C1 5.97036 1.097 6.54167 1.28545 7.0747C1.47391 7.60773 1.75014 8.09206 2.09836 8.50002L8.50001 16L14.9016 8.50002C15.6049 7.6761 16 6.55862 16 5.39341C16 4.22821 15.6049 3.11073 14.9016 2.28681C14.1984 1.46289 13.2446 1.00001 12.25 1.00001C11.2554 1.00001 10.3016 1.46289 9.59833 2.28681L8.50001 3.57358L7.40168 2.28681C7.05346 1.87884 6.64006 1.55522 6.18509 1.33443C5.73011 1.11364 5.24248 1 4.75002 1C4.25756 1 3.76992 1.11364 3.31495 1.33443C2.85998 1.55522 2.44658 1.87884 2.09836 2.28681V2.28681Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="visually-hidden">Wishlist</span> 
                                </a>
                            </li>
						<?php }?>
						
						<?php if(!isset($_SESSION['user_id'])){?>
                            <li class="header__account--items">
                                <a class="header__account--btn d-sm-2-none" href="login.php">
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16 16V14.3333C16 13.4493 15.6049 12.6014 14.9016 11.9763C14.1984 11.3512 13.2446 11 12.25 11H4.75C3.75544 11 2.80161 11.3512 2.09835 11.9763C1.39509 12.6014 1 13.4493 1 14.3333V16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.5 7.66667C10.5711 7.66667 12.25 6.17428 12.25 4.33333C12.25 2.49238 10.5711 1 8.5 1C6.42893 1 4.75 2.49238 4.75 4.33333C4.75 6.17428 6.42893 7.66667 8.5 7.66667Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="visually-hidden">My Account</span> 
                                </a>
                            </li>
							<?php } else {  ?>
							<li class="header__account--items">
                                <a class="header__account--btn d-sm-2-none" href="user.php">
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16 16V14.3333C16 13.4493 15.6049 12.6014 14.9016 11.9763C14.1984 11.3512 13.2446 11 12.25 11H4.75C3.75544 11 2.80161 11.3512 2.09835 11.9763C1.39509 12.6014 1 13.4493 1 14.3333V16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.5 7.66667C10.5711 7.66667 12.25 6.17428 12.25 4.33333C12.25 2.49238 10.5711 1 8.5 1C6.42893 1 4.75 2.49238 4.75 4.33333C4.75 6.17428 6.42893 7.66667 8.5 7.66667Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="visually-hidden">My Account</span> 
                                </a>
                            </li>
							<?php } ?>
							
							<?php if(!isset($_SESSION['user_id'])){?>
                            <li class="header__account--items header__minicart--items">
                                <a class="header__account--btn minicart__open--btn" href="login.php" >
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.25 7.66667V4.33333C12.25 3.44928 11.8549 2.60143 11.1517 1.97631C10.4484 1.35119 9.49456 1 8.5 1C7.50544 1 6.55161 1.35119 5.84835 1.97631C5.14509 2.60143 4.75 3.44928 4.75 4.33333V7.66667M1.9375 6H15.0625L16 16H1L1.9375 6Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>  
                                    </span>
                                    <span class="items__count">0</span> 
                                </a>
                            </li>
							<?php }else{ ?>
							<li class="header__account--items header__minicart--items">
                                <a class="header__account--btn minicart__open--btn" href="javascript:void(0)" data-offcanvas>
                                    <span class="header__account--btn__icon">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.25 7.66667V4.33333C12.25 3.44928 11.8549 2.60143 11.1517 1.97631C10.4484 1.35119 9.49456 1 8.5 1C7.50544 1 6.55161 1.35119 5.84835 1.97631C5.14509 2.60143 4.75 3.44928 4.75 4.33333V7.66667M1.9375 6H15.0625L16 16H1L1.9375 6Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>  
                                    </span>
                                    <span class="items__count">0</span> 
                                </a>
                            </li>
							<?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
							
       
				<div class="offCanvas__minicart">
		<div class="minicart__header">
			<div class="minicart__header--top d-flex justify-content-between align-items-center">
				<h3 class="minicart__title">Shopping Cart</h3>
				<button class="minicart__close--btn" aria-label="minicart close btn" data-offcanvas>
					<svg class="minicart__close--icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
						<path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M368 368L144 144M368 144L144 368"/>
					</svg>
				</button>
			</div>
			<p class="minicart__header--desc">The Glowing products are limited</p>
		</div>

		<div class="cart-container"></div>
	<div class="checkout-container"></div>


			
			<style>
	.primary__btn.minicart__button--link {
		display: inline-block; /* Ensures the button content is treated as a block-level element */
			padding: 0px 7px;
		font-size: 18px; /* Increased font size */
		font-weight: bold; /* Makes the text bold */
		text-align: center; /* Centers the text inside the button */
		background-color: black; /* Sets the background to black */
		color: white; /* Sets text color to white */
		border: 2px solid black; /* Adds a border to the button */
		border-radius: 5px; /* Optional: Adds rounded corners */
		text-decoration: none; /* Removes underline from the link */
		transition: all 0.3s ease; /* Smooth transition for hover effect */
		min-width: 200px; /* Ensures the button has a minimum width */
		white-space: nowrap; /* Prevents text from wrapping onto a new line */
	}

	.primary__btn.minicart__button--link:hover {
		background-color: #333; /* Darkens the background color on hover */
		border-color: #333; /* Matches the border color with the background */
		color: #fff; /* Keeps the text color white on hover */
		transform: scale(1.05); /* Slightly enlarges the button when hovered */
	}


	</style>
	</div>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>		 
	<script>
$(document).ready(function () {
    loadCart();

    function loadCart() {
        $.post("cart_action.php", function (data) {
            const response = JSON.parse(data);
            $(".cart-container").html(response.cartContent);
            $(".total-price").text("₹" + response.totalPrice);
            $(".items__count").text(response.distinctProductCount);
            $(".checkout-container").html(response.checkoutButton); 
        });
    }

    $(document).on("click", ".add-to-cart", function () {
        let id = $(this).data("id");
        let shade_id = $(this).data("shade");
        updateCart("add", id, 1, shade_id);
    });

    $(document).on("click", ".increase, .decrease", function () {
        let id = $(this).data("id");
        let shade_id = $(this).data("shade");
        let qty = parseInt($(this).siblings("input").val()) + ($(this).hasClass("increase") ? 1 : -1);
        qty = Math.max(1, qty);
        updateCart("update", id, qty, shade_id);
    });

    $(document).on("click", ".minicart__product--remove", function () {
        let id = $(this).data("id");
        let shade_id = $(this).data("shade");
        updateCart("remove", id, 0, shade_id);
    });

    function updateCart(action, id, qty, shade_id) {
        $.post("cart_action.php", { action, id, qty, shade_id }, function () {
            loadCart();
        });
    }
});

	</script>
			
       <!-- Start serch box area -->
        <div class="predictive__search--box ">
            <div class="predictive__search--box__inner">
                <h2 class="predictive__search--title">Search Products</h2>
                <form class="predictive__search--form" action="search.php" method="get">
                    <label>
                        <input class="predictive__search--input" placeholder="Search Here" type="text" name="search" autocomplete='off'>
                    </label>
                    <button class="predictive__search--button text-white" aria-label="search button"><svg class="product__items--action__btn--svg" xmlns="http://www.w3.org/2000/svg" width="30.51" height="25.443" viewBox="0 0 512 512"><path d="M221.09 64a157.09 157.09 0 10157.09 157.09A157.1 157.1 0 00221.09 64z" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M338.29 338.29L448 448"/></svg>  </button>
                </form>
            </div>
            <button class="predictive__search--close__btn" aria-label="search close" data-offcanvas>
                <svg class="predictive__search--close__icon" xmlns="http://www.w3.org/2000/svg" width="40.51" height="30.443"  viewBox="0 0 512 512"><path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M368 368L144 144M368 144L144 368"/></svg>
            </button>
        </div>
        <!-- End serch box area -->
        
    </header>
    <!-- End header area -->

   

