 <?php

	include 'conn.php'; 

	$user_id = $_SESSION['user_id'];

		$query = "SELECT c.cart_id, c.pid, c.qty, p.pname, p.price, p.image 
				  FROM cart_tbl c 
				  JOIN product_tbl p ON c.pid = p.pid 
				  WHERE c.cid = ?";
		$stmt = $conn->prepare($query);
		$stmt->bind_param("i", $user_id);
		$stmt->execute();
		$result = $stmt->get_result();

		$cartContent = "";
		$totalPrice = 0;
		$cartCount = 0;

		while ($row = $result->fetch_assoc()) {
			$cartCount += $row['qty'];
			$subtotal = $row['qty'] * $row['price'];
			$totalPrice += $subtotal;

			$cartContent .= '
				<div class="minicart__product--items d-flex" data-id="'.$row['cart_id'].'">
					<div class="minicart__thumb">
						<a href="product-details.html"><img src="assets/img/product/'.$row['image'].'" alt="product-img"></a>
					</div>
					<div class="minicart__text">
						<h4 class="minicart__subtitle"><a href="product-details.html">'.$row['pname'].'</a></h4>
						<div class="minicart__price">
							<span class="minicart__current--price">$'.$subtotal.'</span>
						</div>
						<div class="minicart__text--footer d-flex align-items-center">
							<div class="quantity__box minicart__quantity">
								<button type="button" class="quantity__value decrease qty-btn" data-action="decrease" data-id="'.$row['cart_id'].'">-</button>
								<input type="number" class="quantity__number" value="'.$row['qty'].'" data-counter />
								<button type="button" class="quantity__value increase qty-btn" data-action="increase" data-id="'.$row['cart_id'].'">+</button>
							</div>
							<button class="minicart__product--remove remove-btn" data-id="'.$row['cart_id'].'">Remove</button>
						</div>
					</div>
				</div>';
		}

		echo json_encode(['cartContent' => $cartContent, 'cartCount' => $cartCount, 'totalPrice' => $totalPrice]);
?>