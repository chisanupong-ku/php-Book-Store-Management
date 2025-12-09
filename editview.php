<?php
include('Chi_conn.php');

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch the product details based on the product ID
    $sql = "SELECT * FROM Chisanupong_Pro WHERE C_ProID = '$product_id'";
    $result = mysqli_query($conn, $sql);

    // Check if the product is found
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Product not found!";
        exit;
    }
} else {
    echo "No product ID specified.";
    exit;
}

// Check if the status is set in the URL (after update)
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        body {
            background-color: #f5f5f5;
            margin: 0;
            font-family: "Agency FB", sans-serif;
        }
        .container {
            max-width: 1600px;
            margin: 0 auto;
            background-color: #fff;
            text-align: center;
        }
        .header {
            height: 120px;
            background: url('bookshelf2.jpg') no-repeat center center;
            background-size: cover;
        }
        .title {
            padding: 20px;
        }
        .menu {
            padding: 10px;
        }
        form {
            width: 70%; /* Set form width to 70% */
            margin: 0 auto;
            text-align: center;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 8px;
            align-items: center;
        }
        form input, form textarea {
            width: 90%;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
        }
        form button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header"></div>
    <div class="title">
        <h1>Edit Product</h1>
    </div>
    <div class="menu">
        <?php include('menu.php'); ?>
    </div>

    <h2></h2>

    <!-- Show success message if update was successful -->
    <?php if ($status == 'success'): ?>
        <div style="background-color: #4CAF50; color: white; padding: 10px; margin-bottom: 20px;">
            Product updated successfully!
        </div>
    <?php endif; ?>

    <form action="updatepro.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $row['C_ProID']; ?>">

        <input type="text" name="C_ProName" value="<?php echo $row['C_ProName']; ?>" placeholder="Product Name" required>
<input type="text" name="C_Version" value="<?php echo $row['C_Version']; ?>" placeholder="Version">
<input type="date" name="C_WarrantyStartDate" value="<?php echo $row['C_WarrantyStartDate']; ?>">
<input type="date" name="C_WarrantyExpiryDate" value="<?php echo $row['C_WarrantyExpiryDate']; ?>">
<input type="text" name="C_Manufacturer" value="<?php echo $row['C_Manufacturer']; ?>" placeholder="Manufacturer">
<input type="text" name="C_CountryOfManu" value="<?php echo $row['C_CountryOfManu']; ?>" placeholder="Country of Manufacture">
<input type="number" name="C_Price" value="<?php echo $row['C_Price']; ?>" placeholder="Price">
<textarea name="C_Description" placeholder="Description"><?php echo $row['C_Description']; ?></textarea>
<input type="number" name="C_StockQuantity" value="<?php echo $row['C_StockQuantity']; ?>" placeholder="Stock Quantity">
<input type="text" name="C_Cate" value="<?php echo $row['C_Cate']; ?>" placeholder="Category">
<input type="datetime-local" name="C_StockInDate" value="<?php echo $row['C_StockInDate']; ?>">
<input type="file" name="C_ProImg" accept="image/*">
<img src="<?php echo $row['C_ProImg']; ?>" alt="Current Product Image" style="max-width: 150px; margin-top: 10px;">
        <button type="submit" name="submit">Update Product</button>
    </form>
    
    <!-- Include Footer -->
    <?php include('footer.php'); ?>

</div>

</body>
</html>
