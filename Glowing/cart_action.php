<?php
include "conn.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

$uid = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$pid = intval($_POST['id'] ?? 0);
$qty = intval($_POST['qty'] ?? 1);
$shade_id = isset($_POST['shade_id']) && $_POST['shade_id'] !== '' ? intval($_POST['shade_id']) : null;

if ($pid > 0) {
    // Check available quantity based on whether it's a shaded product or not
    if ($shade_id !== null) {
        // For products with shades, check color_tbl
        $stockQuery = "SELECT qty FROM color_tbl WHERE color_id = ? AND pid = ?";
        $stmt = $conn->prepare($stockQuery);
        $stmt->bind_param("ii", $shade_id, $pid);
        $stmt->execute();
        $stockResult = $stmt->get_result();
        $stockData = $stockResult->fetch_assoc();
        $availableQty = $stockData['qty'] ?? 0;
        $stockSource = 'color';
    } else {
        // For products without shades, check product_tbl
        $stockQuery = "SELECT total_qty FROM product_tbl WHERE pid = ?";
        $stmt = $conn->prepare($stockQuery);
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $stockResult = $stmt->get_result();
        $stockData = $stockResult->fetch_assoc();
        $availableQty = $stockData['total_qty'] ?? 0;
        $stockSource = 'product';
    }
    
    if ($action === 'add') {
        $checkQuery = "SELECT * FROM cart_tbl WHERE pid = ? AND cid = ? AND (shade_id = ? OR shade_id IS NULL)";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("iii", $pid, $uid, $shade_id);
        $stmt->execute();
        $result = $stmt->get_result();

		if ($result->num_rows === 0) {
            // Check if requested quantity is available
            if ($availableQty > 0) {
                $insertQuery = "INSERT INTO cart_tbl (cid, pid, qty, status, shade_id) VALUES (?, ?, 1, 'active', ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("iii", $uid, $pid, $shade_id);
                $stmt->execute();
            } else {
                echo json_encode(['status' => 'error', 'message' => 'This shade is out of stock']);
                exit();
            }
        } else {
            $row = $result->fetch_assoc();
            $currentQty = $row['qty'];
            
            // Check if increasing quantity would exceed available stock
            if (($currentQty + 1) > $availableQty) {
                $message = $shade_id !== null ? 'Cannot add more than available stock for this shade' : 'Cannot add more than available stock';
                echo json_encode(['status' => 'error', 'message' => $message]);
                exit();
            }
            
            $updateQtyQuery = "UPDATE cart_tbl SET qty = qty + 1 WHERE pid = ? AND cid = ? AND (shade_id = ? OR shade_id IS NULL)";
            $stmt = $conn->prepare($updateQtyQuery);
            $stmt->bind_param("iii", $pid, $uid, $shade_id);
            $stmt->execute();
        }
    } elseif ($action === 'remove') {
        $deleteQuery = "DELETE FROM cart_tbl WHERE pid = ? AND cid = ? AND (shade_id = ? OR shade_id IS NULL)";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("iii", $pid, $uid, $shade_id);
        $stmt->execute();
    } elseif ($action === 'update' && $qty > 0) {
        // Check if requested quantity is available
        if ($qty > $availableQty) {
            $message = $shade_id !== null ? 'Cannot add more than available stock for this shade' : 'Cannot add more than available stock';
            echo json_encode(['status' => 'error', 'message' => $message]);
            exit();
        }
        $updateQtyQuery = "UPDATE cart_tbl SET qty = ? WHERE pid = ? AND cid = ? AND (shade_id = ? OR shade_id IS NULL)";
        $stmt = $conn->prepare($updateQtyQuery);
        $stmt->bind_param("iiii", $qty, $pid, $uid, $shade_id);
        $stmt->execute();
    }
}

// Fetch Updated Cart Data
$cartQuery = "
    SELECT cart_tbl.*, product_tbl.pname, product_tbl.price, product_tbl.image, 
           IF(cart_tbl.shade_id IS NULL, product_tbl.total_qty, color_tbl.qty) AS available_qty,
           c.name AS category_name, b.bname AS brand_name, cd.name AS shade_name, cd.hex_value AS shade_hex,
           a.name AS admin_name
    FROM cart_tbl
    JOIN product_tbl ON cart_tbl.pid = product_tbl.pid
    JOIN sub_category sc ON product_tbl.subcat_id = sc.subcat_id
    JOIN category c ON sc.cat_id = c.cat_id
    LEFT JOIN brand_tbl b ON product_tbl.brand_id = b.brand_id
    LEFT JOIN color_tbl ON cart_tbl.shade_id = color_tbl.color_id AND cart_tbl.pid = color_tbl.pid
    LEFT JOIN color_details cd ON color_tbl.color_details = cd.id
    LEFT JOIN admin_tbl a ON product_tbl.admin_id = a.admin_id
    WHERE cart_tbl.cid = ?
";

$stmt = $conn->prepare($cartQuery);
$stmt->bind_param("i", $uid);
$stmt->execute();
$cartResult = $stmt->get_result();

$cartContent = '';
$totalPrice = 0;
$distinctProductCount = 0;

if ($cartResult->num_rows > 0) {
    while ($row = $cartResult->fetch_assoc()) {
        $totalPrice += $row['qty'] * $row['price'];
        $distinctProductCount++;
        
        $shadeInfo = '';
        if (!empty($row['shade_name'])) {
            $shadeInfo = "<div class='shade' style='font-size: 16px; display: flex; align-items: center;'>
                <b>Shade:</b> {$row['shade_name']} 
                <span style='background-color: {$row['shade_hex']}; width: 20px; height: 20px; border-radius: 50%; display: inline-block; margin-left: 8px; border: 1px solid #ddd;'></span>
            </div>";
        }

        $brandName = !empty($row['admin_name']) ? $row['admin_name'] : (!empty($row['brand_name']) ? $row['brand_name'] : "N/A");
        
        // Stock information
$stockInfo = '';
if ($row['available_qty'] < 12) {
    $stockInfo = "<div class='stock' style='font-size: 16px; color: red;'>
        <b>Only {$row['available_qty']} left in stock!</b>
    </div>";
}


        $cartContent .= "
        <div class='minicart__product--items d-flex' data-id='{$row['pid']}' data-shade='{$row['shade_id']}' data-max='{$row['available_qty']}'>
            <div class='minicart__thumb'>
                <a href='product_details.php?pid={$row['pid']}'><img src='{$laravelBaseUrl}{$row['image']}' alt='Product' style='height: 100px; width: 100px;'></a>
            </div>
            <div class='minicart__text'>
                <h4 class='minicart__subtitle'>
                    <a href='product-details.html'>{$row['pname']}</a>
                </h4>
                <div class='brand' style='font-size: 16px;'><b>Brand:</b> {$brandName}</div>
                <div class='category' style='font-size: 16px;'><b>Category:</b> {$row['category_name']}</div>
                {$shadeInfo}
                {$stockInfo}
                <div class='minicart__price'>
                    <span class='minicart__current--price' style='font-size:16px'><b>₹{$row['price']}</b></span>
                </div>
                <div class='minicart__text--footer d-flex align-items-center'>
                    <div class='quantity__box minicart__quantity' style='border: ridge; margin-left: 1px; margin-bottom: -7px;'>
                        <button type='button' class='quantity__value decrease' data-id='{$row['pid']}' data-shade='{$row['shade_id']}' style='background: none; border: none;'>-</button>
                        <input type='number' class='quantity__number' value='{$row['qty']}' data-id='{$row['pid']}' data-shade='{$row['shade_id']}' max='{$row['available_qty']}' readonly style='background: none; border: none;' />
                        <button type='button' class='quantity__value increase' data-id='{$row['pid']}' data-shade='{$row['shade_id']}' style='background: none; border: none;'>+</button>
                    </div>
                    <button class='fa-solid fa-trash minicart__product--remove' type='button' data-id='{$row['pid']}' data-shade='{$row['shade_id']}' style='background: none; border: none;color: black;font-size: 18px;'></button>
                </div>
            </div>
        </div>";
    }

    $checkoutButton = "
        <h4>Total Price: <span class='total-price'>₹" . number_format($totalPrice, 2) . "</span></h4>
        <div class='minicart__button d-flex justify-content-center'>
            <a class='primary__btn minicart__button--link' href='checkout.php'>Checkout</a>
        </div>";
} else {
    $cartContent = "<h3 style='text-align:center;font-size: 22px; margin-top: 160px;'>No product is added in the cart</h3>";
    $checkoutButton = '';
}

echo json_encode([
    'status' => 'success',
    'cartContent' => $cartContent,
    'totalPrice' => number_format($totalPrice, 2),
    'distinctProductCount' => $distinctProductCount,
    'checkoutButton' => $checkoutButton
]);
?>