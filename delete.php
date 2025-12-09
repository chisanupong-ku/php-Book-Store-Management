<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>
    <style>
        body { font-family: "Agency FB", sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; }
        .container { 
            max-width: 900px; 
            margin: 30px auto; 
            padding: 30px; 
        }
        .search-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-container input[type="text"] {
            padding: 10px;
            font-size: 24px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            width: 500px;
        }
        .search-container button {
            padding: 8px 12px;
            background-color: #3bb371;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .product-card { 
            display: flex;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px; 
        }
        .product-image img { 
            max-width: 150px;
            height: auto;
            border-radius: 5px; 
        }
        .product-details {
            margin-left: 20px;
            flex: 1;
        }
        .product-details h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .product-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .price {  
            color: #e44d26;
            font-size: 18px;
            font-weight: bold;
        }
        .delete-button {
            display: block;
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #d9534f;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .delete-button:hover {
            background-color: #c9302c;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 8px 12px;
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
        .pagination .disabled {
            color: #ccc;
            pointer-events: none;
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

<div class="container">
    <h2>Product Inventory</h2>
    <?php include('menu.php'); ?>
    <div class="search-container">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <?php
    include('Chi_conn.php');

    if (isset($_GET['id'])) {
        $product_id = (int)$_GET['id']; // Sanitize product ID

        // Delete the product from the database
        $delete_sql = "DELETE FROM Chisanupong_Pro WHERE C_ProID = $product_id";
        if (mysqli_query($conn, $delete_sql)) {
            echo "<script>alert('Product deleted successfully'); window.location.href = 'delete.php';</script>";
        } else {
            echo "<script>alert('Error deleting product'); window.location.href = 'delete.php';</script>";
        }
    }

    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $products_per_page = 5; // Define the number of products per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $products_per_page;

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
        LIMIT $offset, $products_per_page";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='product-card'>
                <div class='product-image'>
                    <img src='{$row['C_ProImg']}' alt='Product Image'>
                    <a href='delete.php?id={$row['C_ProID']}' class='delete-button' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>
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
                </div>
            </div>";
        }
    } else {
        echo "<p>No products found</p>";
    }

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

    echo '<div class="pagination">';
    if ($page > 1) {
        echo '<a href="?page=' . ($page - 1) . '&search=' . $search . '">Previous</a>';
    }
    for ($i = 1; $i <= $total_pages; $i++) {
        echo '<a href="?page=' . $i . '&search=' . $search . '" class="' . ($i == $page ? 'active' : '') . '">' . $i . '</a>';
    }
    if ($page < $total_pages) {
        echo '<a href="?page=' . ($page + 1) . '&search=' . $search . '">Next</a>';
    }
    echo '</div>';

    mysqli_close($conn);
    ?>
</div>
<div class="footer">
    <p>&copy; 2025 Book Store System. </p>
</div>
</body>
</html>
