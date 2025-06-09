<?php
include 'header.php';
include 'conn.php'; // Ensure database connection

// Check if search term is provided
if (!isset($_GET['search']) || empty(trim($_GET['search']))) {
    echo "<h3>No search keyword provided!</h3>";
    include 'footer.php';
    exit;
}

$search = trim($_GET['search']);

// Use prepared statements to prevent SQL injection
$query = "SELECT question, answer FROM faqs WHERE question LIKE ?";
$stmt = mysqli_prepare($conn, $query);
$searchTerm = "%" . $search . "%";
mysqli_stmt_bind_param($stmt, "s", $searchTerm);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Search Results - Your Website</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* FAQ Section */
        .faq-section {
            margin-bottom: 16px;
        }

        .faq-section h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 2rem;
            color: rgb(17, 24, 39);
        }

        .faq-category {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .faq-item {
            background: white;
            border: 1px solid rgb(229, 231, 235);
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .faq-header {
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .faq-header h3 {
            font-size: 16px;
            font-weight: 500;
            color: rgb(31, 41, 55);
        }

        .faq-header i {
            color: rgb(156, 163, 175);
            transition: transform 0.3s ease;
        }

        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: rgb(249, 250, 251);
            padding: 0 1.25rem;
        }

        .faq-item.active .faq-content {
            padding: 1.25rem;
            border-top: 1px solid rgb(229, 231, 235);
            max-height: 500px; /* Adjust as needed */
        }

        .faq-content p {
            color: rgb(107, 114, 128);
            line-height: 1.6;
        }
    </style>
</head>

<div class="container">
    <!-- FAQ Categories Section -->
    <section class="faq-section mt-4">
        <br>
        <h2>
            <a href="faq.php"><i class="fas fa-chevron-left"></i></a>&nbsp;&nbsp;Search Results for <?php echo htmlspecialchars($search); ?>
        </h2>
        <br>
        <div class="faq-category">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) { ?>
                    <div class="faq-item">
                        <div class="faq-header">
                            <h3><?php echo htmlspecialchars($row['question']); ?></h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-content">
                            <p><?php echo htmlspecialchars($row['answer']); ?></p>
                        </div>
                    </div>
                <?php }
            } else {
                echo "<p>No FAQs found matching your search.</p>";
            }
            ?>
        </div>
    </section>
</div>
<br><br>

<?php include 'footer.php'; ?>

<script>
    document.querySelectorAll('.faq-header').forEach(header => {
        header.addEventListener('click', () => {
            const item = header.parentElement;
            const icon = header.querySelector('.fa-chevron-down');

            // Close other open items
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.fa-chevron-down').style.transform = 'rotate(0deg)';
                }
            });

            // Toggle current item
            item.classList.toggle('active');
            icon.style.transform = item.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0deg)';
        });
    });
</script>
