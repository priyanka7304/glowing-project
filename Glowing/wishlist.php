<?php
include 'conn.php'; // Include your DB connection
include 'header.php';
$user_id = $_SESSION['user_id']; // Assuming the user is logged in

function bookmark($user_id, $pid) {
    global $conn;

    // Check if the user has already bookmarked the post
    $query = "SELECT * FROM wishlist_tbl WHERE cid = '".$user_id."' AND course_id = '".$pid."'";
    $result = mysqli_query($conn, $query);
	
    // Return true if bookmarked, false otherwise
	if (mysqli_num_rows($result) > 0) {
        return true;
    } else {
        return false;
    }	
   
}




if (isset($_GET['id'])) {
    $pid = $_GET['id'];
    $cid=$_SESSION['user_id'];
    $query = "DELETE FROM wishlist_tbl WHERE pid='$pid' AND cid=" .$cid ;
    mysqli_query($conn, $query); 
}
?>


<section class="wishlist__section section--padding">
    <div class="container">
        <div class="wishlist__section--inner">
            <h2 class="wishlist__title mb-30">Wishlist</h2>
            <div class="wishlist__table">
                <table class="wishlist__table--inner">
                    <thead class="wishlist__table--header">
                        <tr class="wishlist__table--header__items">
                            <th class="wishlist__table--header__list">Product</th>
                            <th class="wishlist__table--header__list">Price</th>
                            <!--<th class="wishlist__table--header__list text-center">Stock Status</th>-->
                            <th class="wishlist__table--header__list text-right">&nbsp;Add to Cart</th>
                        </tr>
                    </thead>
                    <tbody class="wishlist__table--body">
                        <?php
                        $str = "SELECT * FROM wishlist_tbl 
                                INNER JOIN product_tbl ON wishlist_tbl.pid = product_tbl.pid 
                                WHERE wishlist_tbl.cid = $user_id";
                        $data = mysqli_query($conn, $str);

                        while ($row = mysqli_fetch_array($data)) { ?>
                        <tr class="wishlist__table--body__items">
                            <td class="wishlist__table--body__list">
                                <div class="wishlist__product d-flex align-items-center">
                                <!-- <i class="fas fa-heart wishlist-icon" data-id="<?php echo $row['pid']; ?>" data-status="filled" onClick="return alert('are you sure you want to delete?')"><a href="?id=<?php echo $row['pid']; ?>"></a></i> -->
                                <a href="?id=<?php echo $row['pid']; ?>" 
											   class="fas fa-heart wishlist-icon" >
											</a>
                                    <div class="wishlist__thumbnail">
                                       &nbsp;&nbsp;&nbsp; <a href="product_details.php?pid=<?php echo $row['pid']; ?>"><img class="border-radius-5" src="http://127.0.0.1:8000/storage/<?php echo $row['image']; ?>" alt="product"></a>
                                    </div>
                                    <div class="wishlist__content">
                                        <h3 class="wishlist__content--title h4"><a href="product-details.html"><?php echo $row['pname']; ?></a></h3>
                                    </div>
                                </div>
                            </td>
                            <td class="wishlist__table--body__list">
                                ₹<?php echo $row['price']; ?>
                            </td>
                           <!-- <td class="wishlist__table--body__list text-center">
                                <span class="in__stock text__secondary">In Stock</span>
                            </td>-->
                            <td class="wishlist__table--body__list ">
                                <form action="cart_action.php" method="post">
								<input type="hidden" name="hiddenid" value="<?php echo $row['pid']?>">
								<button class="add-to-cart" name="btn" type="submit" id="add">Add to Cart <i class="fas fa-shopping-cart"></i></button>
							</form>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="continue__shopping d-flex justify-content-between">
                    <a class="continue__shopping--link" href="index.php">Continue shopping</a>
                    <a class="continue__shopping--clear" href="shop.php">View All Products</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>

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
 
</script>

<style>
/* Wishlist Section */
.wishlist__section {
    padding: 50px 0;
}

.wishlist__title {
    font-size: 32px;
    font-weight: 600;
    color: #333;
}

.wishlist__table {
    width: 100%;
    margin-top: 30px;
}

.wishlist__table--inner {
    width: 100%;
    border-collapse: collapse;
}



.wishlist__table--header__list {
    padding: 12px 15px;
    text-align: left;
    font-size: 16px;
    color: #333;
}

.wishlist__table--body__items {
    border-bottom: 1px solid #ddd;
}

.wishlist__table--body__list {
    padding: 12px 15px;
}

.wishlist__product {
    display: flex;
    align-items: center;
}

.wishlist__thumbnail img {
    width: 70px;
    height: 70px;
    object-fit: cover;
}

.wishlist__content {
    margin-left: 15px;
}

.wishlist__content--title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.wishlist__price {
    font-size: 16px;
    color: #FF5733;
}

.wishlist__cart--btn {
    background-color: #FF5733;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-align: center;
    display: inline-block;
    font-size: 14px;
    cursor: pointer;
}

.wishlist-icon {
    font-size: 24px;
    cursor: pointer;
    color: #FF5733;
    margin-left: 10px;
}

.wishlist-icon.filled {
    color: #F00;
}

/* Continue shopping section */
.continue__shopping {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}



/* Footer Alert Styling */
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

/* Fade out the alert after 2 seconds */
.footer-alert.fade-out {
    opacity: 0;
}
.add-to-cart {
            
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
</style>
<?php
	include 'footer.php';
?>
