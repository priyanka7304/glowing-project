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

$data = isset($_GET['search']) ? $_GET['search'] : '';
$search = !empty($data) ? "%$data%" : "";
$limit = 12; // Number of products per page
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$offset = ($page - 1) * $limit;
$searchData = "";
$max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 10000;
$subcategoryFilter = "";
$subcategoryIds = "";

if (!empty($search)) {
    $searchData = "AND p.pname LIKE ?";
}

// Process subcategory filter
if (!empty($_POST['subcategories'])) {
    parse_str($_POST['subcategories'], $subcategory);
    if (!empty($subcategory['subcategory'])) {
        $subcategoryIds = implode(",", $subcategory['subcategory']);
        $subcategoryFilter = "AND p.subcat_id IN ($subcategoryIds)";
    }
}

// Process brand filter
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

// Add subcategory filter to the conditions
if (!empty($subcategoryFilter)) {
    $filterConditions .= " $subcategoryFilter";
}

// Add price range filter to the conditions
$filterConditions .= " AND p.price BETWEEN 100 AND $max_price";

// Fetch total number of products with filters applied
$total_query = "SELECT COUNT(*) as total FROM product_tbl p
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
                $searchData";


$total_stmt = $conn->prepare($total_query);
if (!empty($search)) {
    $total_stmt->bind_param("s", $search);
}
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

// Generate pagination links
for ($i = 1; $i <= $total_pages; $i++) {
    echo '<a href="#" class="pagination-link' . ($page == $i ? ' active' : '') . '" data-page="' . $i . '">' . $i . '</a>';
}
?>
