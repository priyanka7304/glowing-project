<?php
include('conn.php');

$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = 12; // Number of products per page
$offset = ($page - 1) * $limit;

$filterConditions = "";
$max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 10000;
$subcategoryFilter = "";
$subcategoryIds = "";

if (!empty($_POST['filters'])) {
    parse_str($_POST['filters'], $subcategory);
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
                $filterConditions";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

if ($total_pages > 1) {
    echo '<div class="pagination">';
    for ($i = 1; $i <= $total_pages; $i++) {
        echo '<a href="?page=' . $i . '" class="' . ($page == $i ? 'active' : '') . '">' . $i . '</a>';
    }
    echo '</div>';
}
?>
