<?php
// Include your database connection
include('conn.php');

// Get the sub_category from the GET request
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Prepare the SQL query to join product_tbl and sub_category based on sub_category name
$query = "
    SELECT product_tbl.* ,sub_category.name as category
    FROM product_tbl
    INNER JOIN sub_category ON product_tbl.subcat_id = sub_category.subcat_id 
    WHERE sub_category.name ='".$category."'";
//echo $query;
   
$data=mysqli_query($conn,$query);
// Check if any products are found
$products = [];
if ($data->num_rows > 0) {
    while ($row = $data->fetch_assoc()) {
        $products[] = $row;
    }
}
// Return the products as JSON
echo json_encode([
    'success' => true,
    'products' => $products
]);
?>
