<?php
include 'conn.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
if(isset($_GET['caid']))
{
	$caid = $_GET['caid'];
	$sqli = "SELECT * FROM customer_address_tbl WHERE caid = '$caid'";
	$result = mysqli_query($conn, $sqli);
	$row = mysqli_fetch_assoc($result);
	$addresses=$row;
	
}
else
{
	$sqli = "SELECT * FROM customer_address_tbl WHERE cid = '$user_id'";
	$result = mysqli_query($conn, $sqli);
	$addresses = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$addresses[] = $row;
	}
}
echo json_encode($addresses);
?>
