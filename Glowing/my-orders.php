<?php

session_start();
include 'conn.php';
$uid = $_SESSION['user_id'];
$query = "SELECT 
	o.order_id,
    o.order_date_time,
    o.order_status
FROM 
    order_tbl o
JOIN 
    payment_tbl pay ON pay.order_id = o.order_id
WHERE 
    pay.user_id =  $uid

ORDER BY 
    o.order_date_time DESC;
";

$data = mysqli_query($conn, $query);
$total_orders = mysqli_num_rows($data);
?>


                    <?php if ($total_orders > 0) { ?>
                        <div class="order-history-container" style="width: 95%;">
                            <table class="account__table" > 
                                <thead class="account__table--header">
                                    <tr class="account__table--header__child">
                                        
                                        <th class="account__table--header__child--items">OrderId</th>
                                        <th class="account__table--header__child--items">Date</th>
                                        <th class="account__table--header__child--items">Status</th>
                                        
                                        
                                      <!--  <th class="account__table--header__child--items">Invocie</th> -->
                                    </tr>
                                </thead>
                                <tbody class="account__table--body mobile__none">
                                    <?php while ($row = mysqli_fetch_array($data)) { ?>
									
                                        <tr class="account__table--body__child">
										
                                            
                                            <td class="account__table--body__child--items">
											<a href="invoice.php?order_id=<?php echo $row['order_id']?>"><i class="fa fa-info-circle" aria-hidden="true"></i></a>&nbsp;&nbsp;
												<?php echo sprintf("#%04d", $row['order_id']); ?>

											</td>
											<td class="account__table--body__child--items">
											
											<?php echo date('d-m-y', strtotime($row['order_date_time'])); ?>
											</td>

                                            
                                            <td class="account__table--body__child--items"><?php echo $row['order_status']; ?></td>
											
                                           <!-- <td class="account__table--body__child--items">
												<button class="btn btn-primary" id="downloadBtn">
													<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
													</svg>
													Download
												</button>
											</td>--->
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
				
<style>
/* Order History Container */
.order-history-container {
    max-height: 550px; /* Increased container size */
    overflow-y: auto;
    border-radius: 10px;
    background: #fff;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    border: 1px solid #e0e0e0;
    position: relative;
}

/* Smooth Scrollbar */
.order-history-container::-webkit-scrollbar {
    width: 8px;
}

.order-history-container::-webkit-scrollbar-thumb {
    background: black; /* Changed to black */
    border-radius: 10px;
}

.order-history-container::-webkit-scrollbar-thumb:hover {
    background: #333; /* Slightly lighter black */
}

/* Table Styling */
.account__table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Poppins', sans-serif;
}

/* Fixed Header */
.account__table thead {
    position: sticky;
    top: 0;
    background-color: white;
    color: black;
    z-index: 100;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Table Header */
.account__table--header__child {
    background: #f8f9fa;
    font-weight: bold;
}

/* Table Body */
.account__table--body__child {
    border-bottom: 1px solid #e0e0e0;
}

/* Responsive Table */
@media screen and (max-width: 768px) {
    .account__table thead {
        display: none;
    }

    .account__table--body__child {
        display: block;
        margin-bottom: 10px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 10px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .account__table--body__child--items {
        display: flex;
        justify-content: space-between;
        padding: 8px 10px;
        font-size: 14px;
    }

    .account__table--body__child--items img {
        width: 60px;
        height: 60px;
    }
}

.btn:hover {
    background-color: #f9fafb;
    border-color: #d1d5db;
    box-shadow: var(--shadow-md);
}

.btn-primary {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
    color:black;
}

.btn svg {
    margin-right: 0.5rem;
    width: 16px;
    height: 16px;
}
</style>