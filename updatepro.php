<?php
include('Chi_conn.php');

// Function to Update Product Without Image
function updateProductWithoutImage($conn, $product_id, $product_name, $version, $warranty_start, $warranty_expiry, $manufacturer, $country, $price, $description, $stock_quantity, $category, $stock_in_date, $current_image) {
    // ตรวจสอบค่า stock_in_date และใช้ NULL ถ้าไม่มีค่า
    $stock_in_date = !empty($stock_in_date) ? $stock_in_date : NULL;
    
    // Prepare the SQL query to update the product details
    $sql = "UPDATE Chisanupong_Pro SET 
            C_ProName = ?, C_Version = ?, C_WarrantyStartDate = ?, 
            C_WarrantyExpiryDate = ?, C_Manufacturer = ?, 
            C_CountryOfManu = ?, C_Price = ?, 
            C_Description = ?, C_StockQuantity = ?, C_Cate = ?, 
            C_StockInDate = ?, C_ProImg = ? 
            WHERE C_ProID = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind the parameters for the prepared statement
        mysqli_stmt_bind_param($stmt, 'ssssssssssssi', 
            $product_name, $version, $warranty_start, 
            $warranty_expiry, $manufacturer, 
            $country, $price, 
            $description, $stock_quantity, $category, 
            $stock_in_date, $current_image, $product_id
        );

        // Execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                alert('Product updated successfully without image!');
                window.location = 'editview.php?id=" . $product_id . "';
            </script>";
        } else {
            echo "Error updating product: " . mysqli_stmt_error($stmt);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing the statement: " . mysqli_error($conn);
    }
}

// Function to Update Product With Image
function updateProductWithImage($conn, $product_id, $product_name, $version, $warranty_start, $warranty_expiry, $manufacturer, $country, $price, $description, $stock_quantity, $category, $stock_in_date, $image_tmp_name, $image_name) {
    $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
    $image_new_name = uniqid('product_', true) . '.' . $image_ext;
    $image_destination = 'Productimg/' . $image_new_name;

    if (move_uploaded_file($image_tmp_name, $image_destination)) {
        $stock_in_date = !empty($stock_in_date) ? $stock_in_date : NULL;
        
        $sql = "UPDATE Chisanupong_Pro SET 
                C_ProName = ?, C_Version = ?, C_WarrantyStartDate = ?, 
                C_WarrantyExpiryDate = ?, C_Manufacturer = ?, 
                C_CountryOfManu = ?, C_Price = ?, 
                C_Description = ?, C_StockQuantity = ?, C_Cate = ?, 
                C_StockInDate = ?, C_ProImg = ? 
                WHERE C_ProID = ?";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, 'ssssssssssssi', 
                $product_name, $version, $warranty_start, 
                $warranty_expiry, $manufacturer, 
                $country, $price, 
                $description, $stock_quantity, $category, 
                $stock_in_date, $image_destination, $product_id
            );

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                    alert('Product updated successfully with image!');
                    window.location = 'editview.php?id=" . $product_id . "';
                </script>";
            } else {
                echo "Error updating product: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing the statement: " . mysqli_error($conn);
        }
    } else {
        echo "Failed to upload the image.";
        exit;
    }
}

// Check if the form is submitted
if (isset($_POST['submit'])) {
    $product_id = $_POST['id'];
    $product_name = $_POST['C_ProName'];
    $version = $_POST['C_Version'];
    $warranty_start = $_POST['C_WarrantyStartDate'];
    $warranty_expiry = $_POST['C_WarrantyExpiryDate'];
    $manufacturer = $_POST['C_Manufacturer'];
    $country = $_POST['C_CountryOfManu'];
    $price = $_POST['C_Price'];
    $description = $_POST['C_Description'];
    $stock_quantity = $_POST['C_StockQuantity'];
    $category = $_POST['C_Cate'];
    $stock_in_date = $_POST['C_StockInDate'];

    $image_name = $_FILES['C_ProImg']['name'];
    $image_tmp_name = $_FILES['C_ProImg']['tmp_name'];
    $image_error = $_FILES['C_ProImg']['error'];

    if ($image_error === 4) {
        $sql = "SELECT C_ProImg FROM Chisanupong_Pro WHERE C_ProID = '$product_id'";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $current_image = $row['C_ProImg'];
            updateProductWithoutImage($conn, $product_id, $product_name, $version, $warranty_start, $warranty_expiry, $manufacturer, $country, $price, $description, $stock_quantity, $category, $stock_in_date, $current_image);
        } else {
            echo "Error fetching current image.";
        }
    } else {
        if ($image_error === 0) {
            updateProductWithImage($conn, $product_id, $product_name, $version, $warranty_start, $warranty_expiry, $manufacturer, $country, $price, $description, $stock_quantity, $category, $stock_in_date, $image_tmp_name, $image_name);
        } else {
            echo "Error uploading image.";
        }
    }
}
?>