<?php
include 'header.php';
$uid = $_SESSION['user_id'];
$query = "SELECT 
    order_tbl.order_id,
    COALESCE(brand_tbl.bname, admin_tbl.name) AS bname, -- Fetch brand/admin name
    order_tbl.grand_total AS bill_amount,
    order_tbl.order_date_time,
    order_tbl.order_status,
    product_tbl.pid, 
    product_tbl.image,
    product_tbl.pname 		
FROM order_tbl
JOIN billing_tbl ON order_tbl.billing_id = billing_tbl.billing_id
JOIN order_details ON order_tbl.order_id = order_details.order_id
JOIN cart_tbl ON order_details.cart_id = cart_tbl.cart_id
JOIN product_tbl ON cart_tbl.pid = product_tbl.pid
JOIN customer_tbl ON order_tbl.cid = customer_tbl.cid 
LEFT JOIN brand_tbl ON product_tbl.brand_id = brand_tbl.brand_id 
LEFT JOIN admin_tbl ON product_tbl.admin_id = admin_tbl.admin_id 
WHERE customer_tbl.cid = $uid";

$data = mysqli_query($conn, $query);
$total_orders = mysqli_num_rows($data);
?>

<style>
/* Thin Scrollbar */
.order-history-container {
    max-height: 460px; /* Approx height for 5 products */
    overflow-y: auto;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* Customize scrollbar */
.order-history-container::-webkit-scrollbar {
    width: 8px;
}

.order-history-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.order-history-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<!-- my account section start -->
<section class="my__account--section section--padding">
    <div class="container">
        <p class="account__welcome--text">Hello, <?php echo $_SESSION['user_name']; ?> welcome to your dashboard!</p>
        <div class="my__account--section__inner border-radius-10 d-flex">
            <?php include 'user.php'; ?>
            <div class="account__wrapper">
                <div class="account__content">
                    <h2 class="account__content--title h3 mb-20">Orders History</h2>

                    <?php if ($total_orders > 0) { ?>
                        <div class="order-history-container">
                            <table class="account__table">
                                <thead class="account__table--header">
                                    <tr class="account__table--header__child">
                                        <th class="account__table--header__child--items">Product</th>
                                        <th class="account__table--header__child--items">Date</th>
                                        <th class="account__table--header__child--items">Payment Status</th>
                                        <th class="account__table--header__child--items">Fulfillment Status</th>
                                        <th class="account__table--header__child--items">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="account__table--body mobile__none">
                                    <?php while ($row = mysqli_fetch_array($data)) { ?>
                                        <tr class="account__table--body__child">
                                            <td class="account__table--body__child--items">
                                                <img src="http://127.0.0.1:8000/storage/<?php echo $row['image']; ?>" style="width: 92px;">
                                                <?php echo $row['pname']; ?>
                                            </td>
                                            <td class="account__table--body__child--items"><?php echo $row['order_date_time']; ?></td>
                                            <td class="account__table--body__child--items">Paid</td> <!-- Add actual payment status here -->
                                            <td class="account__table--body__child--items"><?php echo $row['order_status']; ?></td>
                                            <td class="account__table--body__child--items">
                                                <i class="fa fa-inr" aria-hidden="true"></i> <?php echo $row['bill_amount']; ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p style="color: red; font-size: 16px; text-align: center; margin-top: 20px;">
                            You have not ordered any product.
                        </p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- my account section end -->

<?php include 'footer.php'; ?>
