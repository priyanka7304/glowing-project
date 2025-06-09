<?php
include 'header.php';
include_once 'conn.php';
// session_start();
$order_id=$_GET['order_id'];
$orderquery="select * from order_tbl where order_id=".$order_id;
$orderdata=mysqli_query($conn,$orderquery);
$order=mysqli_fetch_array($orderdata);
$userquery="select * from customer_tbl where cid=".$_SESSION['user_id'];
$userdata=mysqli_query($conn,$userquery);
$user=mysqli_fetch_array($userdata);

$date = date("d-m-Y"); // Get the current date
$year = date("Y"); // Get the current date

// $query="select * from order_details where order_id=".$order_id;
$query = "SELECT p.pname, p.price, od.qty, od.subtotal, cd.name AS color_name
          FROM order_details od
          JOIN product_tbl p ON od.pid = p.pid
          LEFT JOIN color_tbl ct ON od.cid = ct.color_id
          LEFT JOIN color_details cd ON ct.color_details = cd.id
          WHERE od.order_id = $order_id";

$data=mysqli_query($conn,$query);
$subtotal=0;
?>


<style>

.main-container{
     margin: 0; 
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}

/* .body-root {
    --bg-primary: #f9fafb;
    --bg-secondary: #ffffff;
    --border-color: #e5e7eb;
    --border-light: #f3f4f6;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    background-color: var(--bg-primary);
    color: var(--text-primary);
    line-height: 1.5;
    padding: 2rem;
}
 */



.invoice-container {
    max-width: 850px;
    margin: 0 auto 20px;
    background-color: var(--bg-secondary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    margin-top: 1.5rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid var(--border-color);
}

.invoice-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.invoice-header {
    padding: 2.5rem;
    border-bottom: 1px solid var(--border-light);
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.logo-section {
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}

.logo {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    letter-spacing: -0.5px;
    display: flex;
    align-items: center;
}

.logo::before {
    content: '';
    display: inline-block;
    width: 24px;
    height: 24px;
    margin-right: 10px;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    border-radius: 50%;
}

.invoice-title {
    font-size: 2.5rem;
    font-weight: 300;
    letter-spacing: -1px;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
    line-height: 1.2;
}

.receipt-badge {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    background-color: #f3f4f6;
    color: var(--text-tertiary);
    padding: 0.25rem 0.75rem;
    border-radius: 2rem;
    display: inline-block;
    font-weight: 500;
    margin-top: 0.5rem;
}

.customer-info {
    margin-top: 1.5rem;
    font-size: 0.9rem;
    color: var(--text-secondary);
    line-height: 1.6;
}

.invoice-details {
    text-align: right;
}

.invoice-id {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
}

.invoice-date {
    font-size: 0.9rem;
    color: var(--text-tertiary);
}

.invoice-body {
    padding: 2.5rem;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 2rem;
}
.btn-primary:focus, 
.btn-primary:active {
    outline: none !important;
    box-shadow: none !important;
    background-color: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
    color: white !important;
}

th {
    text-align: left;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
    font-weight: 500;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-tertiary);
}

td,th {
    padding: 1.25rem 5rem;
    border-bottom: 1px solid var(--border-light);
    font-size: 0.95rem;
    color: var(--text-primary);
}

.text-right {
    text-align: right;
}

.product-name {
    font-weight: 500;
    color: var(--text-primary);
}

.invoice-summary {
    padding-top: 1.5rem;
    border-top: 1px solid var(--border-light);
}

.summary-row {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.summary-label {
    width: 120px;
    text-align: left;
    padding-right: 1.5rem;
    color: var(--text-tertiary);
}

.summary-value {
    width: 120px;
    text-align: right;
    font-weight: 500;
}

.summary-total {
    font-size: 1.25rem;
    font-weight: 600;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
    color: var(--text-primary);
}

.invoice-footer {
    padding: 1.5rem 2.5rem;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border-top: 1px solid var(--border-light);
    text-align: center;
}

.company-name {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-tertiary);
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.divider {
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    margin: 0.75rem auto;
    border-radius: 1px;
}

.footer-text {
    font-size: 0.8rem;
    color: var(--text-tertiary);
}

.actions {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 1rem;
    margin-right: 34rem;

}

.btn {
    display: inline-flex;
    align-items: center;
    padding: 0.6rem 1.2rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
    background-color: var(--bg-secondary);
    cursor: pointer;
    font-size: 0.875rem;
    margin-left: 0.5rem;
    font-weight: 500;
    color: var(--text-secondary);
    transition: all 0.2s ease;
    box-shadow: var(--shadow-sm);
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

.payment-info {
    margin-top: 2rem;
    padding: 1.5rem;
    background-color: #f8fafc;
    border-radius: var(--radius-md);
    border: 1px solid var(--border-light);
}

.payment-info-title {
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: var(--text-primary);
}

.payment-detail {
    display: flex;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.payment-label {
    width: 120px;
    color: var(--text-tertiary);
}

.payment-value {
    font-weight: 500;
    color: var(--text-secondary);
}

.terms {
    margin-top: 2rem;
    font-size: 0.8rem;
    color: var(--text-tertiary);
    line-height: 1.5;
}

@media print {
    body {
        background-color: #fff;
        padding: 0;
    }
    
    .new-container {
        max-width: 100%;
        margin: 0;
    }
    
    .invoice-container {
        box-shadow: none;
        margin: 0;
        transform: none;
        border: none;
    }
    
    .actions {
        display: none;
    }
}

@media (max-width: 768px) {
    .invoice-header {
        flex-direction: column;
        padding: 1.5rem;
    }
    
    .invoice-details {
        text-align: left;
        margin-top: 1.5rem;
    }
    
    .invoice-body {
        padding: 1.5rem;
    }
    
    .summary-row {
        flex-direction: column;
        align-items: flex-end;
    }
    
    .summary-label, .summary-value {
        width: auto;
        padding: 0.25rem 0;
    }
    
    .btn {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    body {
        padding: 1rem;
    }
    
    .invoice-title {
        font-size: 1.8rem;
    }
    
    th, td {
        font-size: 0.8rem;
    }
    
    .terms {
        font-size: 0.7rem;
    }
}

</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="body-root">
    <div class="main-container">
    <div class="new-container">
        <div class="actions">
            
            <button class="btn btn-primary" id="downloadBtn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Download PDF
            </button>
        </div>

        <div class="invoice-container">
            <div class="invoice-header">
                <div>
                    <div class="logo-section">
                    <img src="assets/img/logo.png" alt="GLOWING" height="30px">
                    </div>
                    
                    <div class="invoice-title">Invoice</div>
                    <div class="receipt-badge">Receipt</div>
                    
                    <div class="customer-info">
                        <div><strong id="customerName"><?php echo $user['name']?></strong></div>
                        <div id="customerEmail"><?php echo $user['email']?></div>
                    </div>
                </div>
                
                <div class="invoice-details">
                    <div class="invoice-id" id="invoiceId">INV-<?php echo $year;?>-<?php echo $order['order_id'];?></div>
                    <div class="invoice-date" id="invoiceDate">order date:<?php echo $date;?></div>
                </div>
            </div>
            
            <div class="invoice-body">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50%;">Product</th>
                            <th class="text-right">Price</th>
                            <th class="text-right">Quantity</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody id="invoiceItems">

                    <?php while($row=mysqli_fetch_array($data)){?>
                <!-- // $pid=$row['pid'];
                // $query = "SELECT *
                // FROM product_tbl p
                // WHERE p.pid = $pid";
                // $colorquery="SELECT color_details.name FROM order_details,color_tbl,color_details where order_details.cid=color_tbl.color_id and color_details.id=color_tbl.color_details and order_details.order_id=".$order_id;
                //       $pdata=mysqli_query($conn,$query);
                //       $cdata=mysqli_query($conn,$colorquery);
                // $product=mysqli_fetch_array($pdata);
                // $color=mysqli_fetch_array( $cdata);
                // ?> -->
            <tr>
              <td><?php echo $row['pname'].'('.$row['color_name'].')'?></td>
              <td style="padding-left:68px;"><?php echo $row['price']?></td>
              <td style="padding-left:68px;"><?php echo $row['qty']?></td>
              <td style="padding-left:68px;"><?php echo $row['subtotal']; $subtotal=$subtotal+$row['subtotal'];?></td>
            
            </tr>
        
            <?php }?>
           
                    </tbody>
                </table>
                
                <div class="invoice-summary">
                    <div class="summary-row">
                        <div class="summary-label">Subtotal</div>
                        <div class="summary-value" id="subtotal">₹<?php echo $subtotal?></div>
                    </div>
                    
                   
                    
                    <div class="summary-row summary-total">
                        <div class="summary-label">Total</div>
                        <div class="summary-value" id="total">₹<?php echo $order['grand_total'];?></div>
                    </div>
                </div>
    
    </div>
                
</div>
</body>
</html>
<!-- Add this script in your HTML file -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    document.getElementById('downloadBtn').addEventListener('click', function () {
        const element = document.querySelector('.invoice-container'); // Select invoice content
        html2pdf().from(element).save('invoice.pdf'); // Convert to PDF and download
    });
    document.getElementById('printBtn').addEventListener('click', function () {
    const printContent = document.querySelector('.invoice-container').innerHTML;
    const originalContent = document.body.innerHTML;

    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;
});

</script>
<?php include 'footer.php';?>