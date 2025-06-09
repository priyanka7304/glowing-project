<?php
include('conn.php');

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$filterConditions = "";
$wishlist_items = [];

if ($user_id) {
    $wishlist_query = "SELECT pid FROM wishlist_tbl WHERE cid = '$user_id'";
    $wishlist_result = mysqli_query($conn, $wishlist_query);
    while ($row = mysqli_fetch_assoc($wishlist_result)) {
        $wishlist_items[] = $row['pid']; // Store all wishlist product IDs
    }
}

$limit = 12; // Number of products per page
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$offset = ($page - 1) * $limit;

$filterConditions = "";
$max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 10000;
$subcategoryFilter = "";
$subcategoryIds = "";

if (!empty($_POST['subcategories'])) {
    parse_str($_POST['subcategories'], $subcategory);
    if (!empty($subcategory['subcategory'])) {
        $subcategoryIds = implode(",", $subcategory['subcategory']);
        $subcategoryFilter = "AND p.subcat_id IN ($subcategoryIds)";
    }
}

if (!empty($_POST['brands'])) {
    parse_str($_POST['brands'], $brand);
    if (!empty($brand['brands'])) {
        $brandIds = implode(",", $brand['brands']);
        if (in_array('1', $brand['brands'])) {
            $filterConditions .= " AND (p.brand_id IN ($brandIds) OR p.admin_id = 1)";
        } else {
            $filterConditions .= " AND p.brand_id IN ($brandIds)";
        }
    }
}

if (!empty($subcategoryFilter)) {
    $filterConditions .= " $subcategoryFilter";
}

$filterConditions .= " AND p.price BETWEEN 100 AND $max_price";

// Fetch total number of products with filters applied
$total_query = "SELECT COUNT(*) as total FROM product_tbl p
                JOIN sub_category sc ON p.subcat_id = sc.subcat_id
                JOIN category c ON sc.cat_id = c.cat_id
                WHERE p.status='Approved'
                AND sc.status='Approved'
                AND c.status='Approved'
                $filterConditions";

$total_stmt = $conn->prepare($total_query);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

// Fetch products for the current page
$query = "SELECT p.*, c.name AS category_name, sc.name AS subcategory_name
          FROM product_tbl p
          JOIN sub_category sc ON p.subcat_id = sc.subcat_id
          JOIN category c ON sc.cat_id = c.cat_id
          LEFT JOIN brand_tbl b ON p.brand_id = b.brand_id
          WHERE p.status = 'Approved'
          AND sc.status = 'Approved'
          AND c.status = 'Approved'
          AND (
              (p.brand_id IS NOT NULL AND b.status = 'Approved')
              OR 
              (p.admin_id IS NOT NULL AND (p.brand_id IS NULL OR b.status IS NULL))
          )
          $filterConditions
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$shades = [];
$shade_query = "SELECT * FROM color_tbl";
$shade_result = mysqli_query($conn, $shade_query);
while ($row = mysqli_fetch_assoc($shade_result)) {
    $shades[$row['pid']][] = $row;
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $isWishlisted = in_array($row['pid'], $wishlist_items) ? 'fas fa-heart' : 'far fa-heart';
        $extraImages = json_decode($row['extra_images']);
        $productShades = $shades[$row['pid']] ?? [];
        ?>
        <div class="product-card" style="height:fit-content">
            <a href="product_details.php?pid=<?= $row['pid']; ?>" target="new">
                <div class="product-image">
                    <img src="<?= $laravelBaseUrl . $row['image']; ?>" alt="Product">
                    <img src="<?= isset($extraImages[0]) ? $laravelBaseUrl . $extraImages[0] : $laravelBaseUrl . $row['image']; ?>" alt="Product Hover Image">
                </div>
            </a>
            <div class="hover-icons">
                <i class="fas fa-search quickview-search-btn" data-id="<?= $row['pid']; ?>" onclick="openModal(<?= $row['pid']; ?>)"></i>
                <i class="fas fa-random compare-btn" data-id="<?= $row['pid']; ?>"></i>
                <i class="wishlist-icon <?= $isWishlisted; ?>" data-id="<?= $row['pid']; ?>" style="<?= ($isWishlisted == 'fas fa-heart') ? 'color:red;' : ''; ?>"></i>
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
                <a href="product_details.php?pid=<?= $row['pid']; ?>" target="new">
                    <p class="product-name"><?= $row['pname']; ?></p>
                    <p class="product-category"><?= $row['category_name']; ?></p>
                </a>
                <?php
                $pid = $row['pid'];
                $rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM rating_tbl WHERE pid = ?";
                $rating_stmt = $conn->prepare($rating_query);
                $rating_stmt->bind_param("i", $pid);
                $rating_stmt->execute();
                $rating_result = $rating_stmt->get_result();
                $rating_data = $rating_result->fetch_assoc();

                $avg_rating = $rating_data['avg_rating'] ?? 0;
                $total_reviews = $rating_data['total_reviews'] ?? 0;

                $full_stars = floor($avg_rating);
                $half_star = ($avg_rating - $full_stars) >= 0.5 ? 1 : 0;
                $empty_stars = 5 - ($full_stars + $half_star);
                ?>
                <div class="product-rating">
                    <span class="stars" style="font-size:12px; color:#FFD700;">
                        <?php
                        for ($i = 0; $i < $full_stars; $i++) echo '<i class="fas fa-star"></i>';
                        if ($half_star) echo '<i class="fas fa-star-half-alt"></i>';
                        for ($i = 0; $i < $empty_stars; $i++) echo '<i class="far fa-star"></i>';
                        ?>
                    </span>
                </div>
                <div class="product-price">
                    <span class="price"><i class="fa fa-inr" aria-hidden="true" style="font-size:11px"></i><?= $row['price']; ?></span>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p style='margin-top: 146px; font-size: 30px; margin-left: 29px;'>No products found.</p>";
}
?>
