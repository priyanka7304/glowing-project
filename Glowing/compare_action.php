<?php
session_start();

if (!isset($_SESSION['compare'])) {
    $_SESSION['compare'] = [];
}

$action = $_POST['action'] ?? '';
$product_id = $_POST['product_id'] ?? '';

$response = ["success" => false, "message" => "", "compare_count" => count($_SESSION['compare'])];

if ($action === 'add' && $product_id) {
    // Check if the product is already in the comparison list
    if (in_array($product_id, $_SESSION['compare'])) {
        $response["message"] = "This product is already in the comparison list.";
    } else {
        // If there's space to add the product
        if (count($_SESSION['compare']) < 2) {
            $_SESSION['compare'][] = $product_id;
            $response["success"] = true;
            $response["compare_count"] = count($_SESSION['compare']);

            // If two products are added, prepare a redirect URL
            if (count($_SESSION['compare']) == 2) {
                $response["message"] = "2nd Product is added to compare list.";
                $response["redirect"] = "compare.php"; // Redirect to compare page
            } else {
                $response["message"] = "1st Product is added to compare list.";
            }
        } else {
            $response["message"] = "You can only compare 2 products.";
        }
    }
}

if ($action === 'remove' && $product_id) {
    $_SESSION['compare'] = array_diff($_SESSION['compare'], [$product_id]);
    $response["success"] = true;
    $response["compare_count"] = count($_SESSION['compare']);
    $response["message"] = "Product removed from comparison.";
}

echo json_encode($response);
exit;
?>
