<?php
include('Chi_conn.php');

// จำนวนสินค้าต่อหน้า
$products_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $products_per_page;

$sql = "SELECT * FROM Chisanupong_Pro LIMIT $start, $products_per_page";
$result = mysqli_query($conn, $sql);

$total_sql = "SELECT COUNT(*) FROM Chisanupong_Pro";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_array($total_result);
$total_products = $total_row[0];
$total_pages = ceil($total_products / $products_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Stock Management System</title>
    <style>
        body {
            font-family: "Agency FB", sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .menu {
            background-color: #333;
            padding: 10px;
            text-align: center;
        }
        .menu a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: inline-block;
        }
        .menu a:hover {
            background-color: #555;
        }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
            padding-top: 120px;
        }

        .product-card {
            display: flex;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            position: relative;
        }
        .product-card img {
            max-width: 150px;
            height: auto;
            border-radius: 5px;
        }
        .product-info {
            margin-left: 20px;
            flex: 1;
        }
        .product-title {
            font-size: 18px;
            font-weight: bold;
        }
        .product-desc {
            font-size: 14px;
            color: #555;
            margin: 10px 0;
        }
        .product-price {
            color: #e44d26;
            font-size: 18px;
            font-weight: bold;
        }
        .product-details {
            font-size: 14px;
            color: #777;
            margin-top: 5px;
        }

        .low-stock {
            color: red;
            font-weight: bold;
        }

        .warning {
            background-color: yellow;
            padding: 5px;
            font-weight: bold;
            color: red;
            margin-top: 10px;
        }

        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 8px 16px;
            margin: 0 5px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #333;
            border-radius: 5px;
        }
        .pagination a.active {
            background-color: #3bb371;
            color: white;
        }

        .footer {
            text-align: center;
            font-size: 22px;
            color: #777;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<?php include('menu.php'); ?>

<div class="container">
    <h2>All Products</h2>

    <?php
    $low_stock_threshold = 10;
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stock_class = ($row['C_StockQuantity'] < $low_stock_threshold) ? 'low-stock' : '';
            $stock_warning = ($row['C_StockQuantity'] < $low_stock_threshold) ? "<div class='warning'>⚠️ This item is running low on stock! Only {$row['C_StockQuantity']} left!</div>" : "";
            
            echo "<div class='product-card'>
                    <img src='{$row['C_ProImg']}' alt='Product Image'>
                    <div class='product-info'>
                        <div class='product-title'>{$row['C_ProName']}</div>
                        <div class='product-desc'>{$row['C_Description']}</div>
                        <div class='product-price'>฿{$row['C_Price']}</div>
                        <div class='product-details'>
                            <strong>Product ID:</strong> {$row['C_ProID']}<br>
                            <strong>Version:</strong> {$row['C_Version']}<br>
                            <strong>Warranty Start Date:</strong> {$row['C_WarrantyStartDate']}<br>
                            <strong>Warranty Expiry Date:</strong> {$row['C_WarrantyExpiryDate']}<br>
                            <strong>Manufacturer:</strong> {$row['C_Manufacturer']}<br>
                            <strong>Country of Manufacture:</strong> {$row['C_CountryOfManu']}<br>
                            <strong>Stock Quantity:</strong> <span class='$stock_class'>{$row['C_StockQuantity']}</span>
                        </div>
                        $stock_warning
                    </div>
                  </div>";
        }
    } else {
        echo "<p>No products found</p>";
    }
    ?>
</div>

<div class="pagination">
        <?php if ($page > 1): ?>
            <a href="showpro.php?page=<?php echo $page - 1; ?>">Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="showpro.php?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="showpro.php?page=<?php echo $page + 1; ?>">Next</a>
        <?php endif; ?>
    </div>
</div>

<div class="footer">
    <p>&copy; 2025 Book Store System.</p>
</div>

</body>
</html>
