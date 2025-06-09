<?php
include('conn.php');

$limit = 12; // Number of products per page
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 10000;
$subcategoryFilter = "";
$subcategoryIds = "";

if (!empty($_POST['filters'])) {
    parse_str($_POST['filters'], $filters);
    if (!empty($filters['subcategory'])) {
        $subcategoryIds = implode("','", $filters['subcategory']);
        $subcategoryFilter = "AND p.subcat_id IN ('$subcategoryIds')";
    }
    if (!empty($filters['brands'])) {
        $brandIds = implode("','", $filters['brands']);
        $brandFilter = "AND p.brand_id IN ('$brandIds')";
    }
}

$filterConditions = "";
if (!empty($brandFilter)) {
    $filterConditions .= " $brandFilter";
}
if (!empty($subcategoryFilter)) {
    $filterConditions .= " $subcategoryFilter";
}

$total_query = "SELECT COUNT(*) as total FROM product_tbl p
                JOIN sub_category sc ON p.subcat_id = sc.subcat_id
                JOIN category c ON sc.cat_id = c.cat_id
				JOIN brand_tbl b ON p.brand_id = b.brand_id  -- ✅ Join with brand_tbl
                WHERE p.status = 'Approved'
                AND sc.status = 'Approved'
                AND c.status = 'Approved'
				AND b.status = 'Approved' 
				AND p.total_qty > 0
                AND p.admin_id IS NULL
                $filterConditions
                AND p.price BETWEEN 100 AND ?";

$stmt = $conn->prepare($total_query);
$stmt->bind_param("i", $max_price);
$stmt->execute();
$total_result = $stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

for ($i = 1; $i <= $total_pages; $i++) {
    echo '<a href="#" class="pagination-link' . ($page == $i ? ' active' : '') . '" data-page="' . $i . '">' . $i . '</a>';
}
?>
