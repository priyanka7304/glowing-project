<?php
header('Content-Type: application/json');
include 'conn.php';  

$input = strtolower(trim($_POST['message']));
$input = mysqli_real_escape_string($conn, $input);  // Prevent SQL injection
$response = "❓ I'm sorry, I don't understand.";

// Improved query with proper LIMIT
$query = "
(SELECT 'product_tbl' AS table_name, pname AS response FROM product_tbl 
 WHERE LOWER(pname) LIKE '%$input%' LIMIT 1)
UNION
(SELECT 'brand_tbl' AS table_name, bname AS response FROM brand_tbl 
 WHERE LOWER(bname) LIKE '%$input%' LIMIT 1)
UNION
(SELECT 'category' AS table_name, name AS response FROM category 
 WHERE LOWER(name) LIKE '%$input%' LIMIT 1)
";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['response' => '⚠️ Oops! Something went wrong. Please try again later.']);
    exit;
}

// Display matching result
if ($row = mysqli_fetch_assoc($result)) {
    $response = "✅ Match found in <b>{$row['table_name']}</b>: " . htmlspecialchars($row['response']);
} else {
    // Fallback keyword-based responses
    if (strpos($input, 'lipstick') !== false) {
        $response = "💄 We have a variety of lipstick shades. Want to try them on?";
    } elseif (strpos($input, 'skincare') !== false) {
        $response = "🌿 Discover our skincare range, including hydrating serums and nourishing creams.";
    } elseif (strpos($input, 'cart') !== false) {
        $response = "🛒 You can view your cart <a href='cart.php'>here</a>.";
    } elseif (strpos($input, 'order') !== false) {
        $response = "📦 Track your order by visiting <a href='order.php'>Order Status</a>.";
    } elseif (strpos($input, 'foundation') !== false) {
        $response = "✨ We offer a range of foundations suitable for different skin tones. Check them out!";
    } elseif (strpos($input, 'offers') !== false) {
        $response = "🔥 Discover the latest offers and discounts on our products. Don't miss out!";
    }
}

echo json_encode(['response' => $response]);
?>
