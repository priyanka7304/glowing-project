<?php
include 'conn.php';

// Handle AJAX request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $max_price = isset($_POST['max_price']) ? intval($_POST['max_price']) : 2000;

    $sql = "SELECT * FROM product_tbl WHERE price BETWEEN 100 AND $max_price";
    $result = mysqli_query($conn, $sql);

    $output = "";
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "<div class='product'>
                        <h3>{$row['pname']}</h3>
                        <p>Price: ₹{$row['price']}</p>
                    </div>";
    }

    echo $output ?: "<p>No products found.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter by Price</title>
    <script>
    function updateRange(value) {
        document.querySelector('.range-value').textContent = `Price: ₹100 — ₹${value}`;
        let percentage = (value / 10000) * 100;
        document.querySelector('.range-slider').style.background = `linear-gradient(to right, black 0%, black ${percentage}%, #ddd ${percentage}%, #ddd 100%)`;

        // AJAX request
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                document.getElementById("product-list").innerHTML = xhr.responseText;
            }
        };
        xhr.send("max_price=" + value);
    }
    </script>
</head>
<body>
    <h2 class="sidebar-title">Filter by Price</h2>
    <input type="range" class="range-slider" min="100" max="10000" step="10" value="2000" oninput="updateRange(this.value)">
    <div class="range-value">Price: ₹100 — ₹2000</div>
    <div id="product-list">
        <?php
        // Initial load with default price 2000
        $sql = "SELECT * FROM product_tbl WHERE price BETWEEN 100 AND 2000";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='product'>
                    <h3>{$row['pname']}</h3>
                    <p>Price: ₹{$row['price']}</p>
                  </div>";
        }
        ?>
    </div>
</body>
</html>
