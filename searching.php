<?php
// Include database connection file
include('Chi_conn.php');

// จำนวนสินค้าต่อหน้า
$products_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $products_per_page;

// ดึงค่าการค้นหา
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// คำสั่ง SQL ดึงข้อมูลสินค้า พร้อมค้นหาจากหลายคอลัมน์
$sql = "SELECT * FROM Chisanupong_Pro 
        WHERE 
        C_ProID LIKE '%$search%' OR 
        C_ProName LIKE '%$search%' OR 
        C_Version LIKE '%$search%' OR 
        C_WarrantyStartDate LIKE '%$search%' OR 
        C_WarrantyExpiryDate LIKE '%$search%' OR 
        C_Manufacturer LIKE '%$search%' OR 
        C_CountryOfManu LIKE '%$search%' OR 
        C_Price LIKE '%$search%' OR 
        C_Description LIKE '%$search%' OR 
        C_StockQuantity LIKE '%$search%' OR 
        C_Cate LIKE '%$search%' OR 
        C_StockInDate LIKE '%$search%' OR 
        C_StockOutDate LIKE '%$search%' 
        LIMIT $start, $products_per_page";

$result = mysqli_query($conn, $sql);

// หาจำนวนสินค้าทั้งหมด
$count_sql = "SELECT COUNT(*) AS total FROM Chisanupong_Pro 
              WHERE 
              C_ProID LIKE '%$search%' OR 
              C_ProName LIKE '%$search%' OR 
              C_Version LIKE '%$search%' OR 
              C_WarrantyStartDate LIKE '%$search%' OR 
              C_WarrantyExpiryDate LIKE '%$search%' OR 
              C_Manufacturer LIKE '%$search%' OR 
              C_CountryOfManu LIKE '%$search%' OR 
              C_Price LIKE '%$search%' OR 
              C_Description LIKE '%$search%' OR 
              C_StockQuantity LIKE '%$search%' OR 
              C_Cate LIKE '%$search%' OR 
              C_StockInDate LIKE '%$search%' OR 
              C_StockOutDate LIKE '%$search%'";

$count_result = mysqli_query($conn, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);
$total_products = $count_row['total'];
$total_pages = ceil($total_products / $products_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>
    <style>
        body { font-family: "Agency FB", sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; }
        .search-container { text-align: center; margin-bottom: 20px; }
        .search-container input[type="text"] { padding: 10px; font-size: 24px; border: 1px solid #ddd; border-radius: 5px; outline: none; width: 500px; }
        .search-container button { padding: 8px 12px; background-color: #3bb371; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .container { max-width: 900px; margin: 30px auto; padding: 30px; }
        .product-card { display: flex; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); margin-bottom: 20px; }
        .product-image img { max-width: 150px; height: auto; border-radius: 5px; }
        .product-details { margin-left: 20px; flex: 1; }
        .product-details h2 { margin: 0; font-size: 18px; color: #333; }
        .product-details p { margin: 5px 0; font-size: 14px; color: #666; }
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
        .price { color:rgb(249, 9, 1); font-size: 18px; font-weight: bold; }
        .pagination { text-align: center; margin-top: 20px; }
        .pagination a { padding: 8px 16px; margin: 0 5px; text-decoration: none; border: 1px solid #ddd; color: #333; border-radius: 5px; }
        .pagination a.active { background-color: #3bb371; color: white; }
        .pagination .disabled { color: #ccc; pointer-events: none; }
        .footer { text-align: center; font-size: 22px; color: #777; margin-top: 30px; }
    </style>
    
</head>
<body>

<div class="container">
    <h2>All Products</h2>
    <?php include('menu.php'); ?>

    <!-- Search form -->
    <div class="search-container">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Display products -->
    <?php
    $low_stock_threshold = 10;
    $low_stock_products = []; // Array to store products with low stock

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stock_class = ($row['C_StockQuantity'] < $low_stock_threshold) ? 'low-stock' : '';
            $stock_warning = ($row['C_StockQuantity'] < $low_stock_threshold) ? "<div class='warning'>⚠️ This item is running  low on stock! Only {$row['C_StockQuantity']} left!</div>" : "";

            // Collect product names with low stock
            if ($row['C_StockQuantity'] < $low_stock_threshold) {
                $low_stock_products[] = $row['C_ProName'];
            }
            
            echo "<div class='product-card'>
                        <div class='product-image'>
                            <img src='{$row['C_ProImg']}' alt='Product Image'>
                        </div>
                        <div class='product-details'>
                            <h2>{$row['C_ProName']}</h2>
                            <p>{$row['C_Description']}</p>
                            <p class='price'>฿{$row['C_Price']}</p>
                            <p><strong>Product ID:</strong> {$row['C_ProID']}</p>
                            <p><strong>Version:</strong> {$row['C_Version']}</p>
                            <p><strong>Warranty Start Date:</strong> {$row['C_WarrantyStartDate']}</p>
                            <p><strong>Warranty Expiry Date:</strong> {$row['C_WarrantyExpiryDate']}</p>
                            <p><strong>Manufacturer:</strong> {$row['C_Manufacturer']}</p>
                            <p><strong>Country of Manufacture:</strong> {$row['C_CountryOfManu']}</p>
                            <p><strong>Stock Quantity:</strong> {$row['C_StockQuantity']}</p>
                            $stock_warning
                        </div>
                  </div>";
        }
        
        // Show the low stock alert once, with the list of product names
        if (count($low_stock_products) > 0) {
            echo "<script>showLowStockAlert(" . json_encode($low_stock_products) . ");</script>";
        }
    } else {
        echo "<p style='text-align: center;'>No products found</p>";
    }
    ?>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo $search; ?>">Previous</a>
        <?php else: ?>
            <span class="disabled">Previous</span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo $search; ?>">Next</a>
        <?php else: ?>
            <span class="disabled">Next</span>
        <?php endif; ?>
    </div>
</div>

<?php mysqli_close($conn); ?>

<div class="footer">
    <p>&copy; 2025 Book Store System.</p>
</div>

</body>
</html>
