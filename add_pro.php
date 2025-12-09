<?php
include('Chi_conn.php'); 

if (isset($_POST['submit'])) {
    $C_ProName = $_POST['C_ProName'];
    $C_Version = $_POST['C_Version'];
    $C_WarrantyStartDate = $_POST['C_WarrantyStartDate'];
    $C_WarrantyExpiryDate = $_POST['C_WarrantyExpiryDate'];
    $C_Manufacturer = $_POST['C_Manufacturer'];
    $C_CountryOfManu = $_POST['C_CountryOfManu'];
    $C_Price = $_POST['C_Price'];
    $C_Description = $_POST['C_Description'];
    $C_StockQuantity = $_POST['C_StockQuantity']; 
    $C_Cate = $_POST['C_Cate'];
    $C_StockInDate = $_POST['C_StockInDate'];

    $image_name = $_FILES['C_ProImg']['name'];
    $image_tmp_name = $_FILES['C_ProImg']['tmp_name'];
    $image_error = $_FILES['C_ProImg']['error'];

    if ($image_error === 0) {
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($image_ext), $allowed_exts)) {
            $image_new_name = uniqid('product_', true) . '.' . $image_ext;
            $image_destination = 'Productimg/' . $image_new_name;

            if (move_uploaded_file($image_tmp_name, $image_destination)) {
                $sql = "INSERT INTO Chisanupong_Pro 
                (C_ProName, C_Version, C_WarrantyStartDate, C_WarrantyExpiryDate, C_Manufacturer, C_CountryOfManu, C_Price, C_Description, C_StockQuantity, C_Cate, C_StockInDate, C_ProImg)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

                if ($stmt = mysqli_prepare($conn, $sql)) {
                    mysqli_stmt_bind_param($stmt, 'ssssssssssss', 
                        $C_ProName, $C_Version, $C_WarrantyStartDate, 
                        $C_WarrantyExpiryDate, $C_Manufacturer, 
                        $C_CountryOfManu, $C_Price, $C_Description, 
                        $C_StockQuantity, $C_Cate, $C_StockInDate, 
                         $image_destination);

                    if (mysqli_stmt_execute($stmt)) {
                        echo "<script>
                            alert('Product details uploaded successfully!');
                            window.location.href = 'showpro.php';
                            </script>";
                    } 
                    else {
                        echo "Database Error: " . mysqli_error($conn);
                    }

                    mysqli_stmt_close($stmt);
                }
            } else {
                echo "Failed to upload the image.";
            }
        } else {
            echo "Invalid image file format.";
        }
    } else {
        echo "Error uploading the image.";
    }
}

mysqli_close($conn); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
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
            background-color:rgb(255, 255, 255);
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
            background-color: #45a049;
            color: #FFFFFF;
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
        <h1>Add Product System</h1>
    </div>
    <div class="menu">
        <style>
    .menu {
        background-color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 10px;
        gap: 20px;
    }
    .menu a {
        text-decoration: none;
        color: #000;
        font-weight: bold;
        padding: 10px 20px;
        transition: background-color 0.3s, border-color 0.3s;
    }
    .menu a:hover {
        background-color: #ccc;
        border-color: #000;
    }
</style>

<?php include('menu.php'); ?>

    </div>

    <h2></h2>
    <form action="add_pro.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="C_ProName" placeholder="Product Name" required>
        <input type="text" name="C_Version" placeholder="Version">
        <input type="date" name="C_WarrantyStartDate">
        <input type="date" name="C_WarrantyExpiryDate">
        <input type="text" name="C_Manufacturer" placeholder="Manufacturer">
        <input type="text" name="C_CountryOfManu" placeholder="Country of Manufacture">
        <input type="number" name="C_Price" placeholder="Price">
        <textarea name="C_Description" placeholder="Description"></textarea>
        <input type="number" name="C_StockQuantity" placeholder="Stock Quantity">
        <input type="text" name="C_Cate" placeholder="Category">
        <input type="datetime-local" id="C_StockInDate" name="StockInDate">
        <input type="file" name="C_ProImg" accept="image/*">
        <button type="submit" name="submit">Add Product</button>
    </form>

    <button onclick="setToday()">Set Today</button>

    <!-- Include Footer -->
    <!-- footer.php -->
<footer>
    <div class="footer-content">
    <?php include('footer.php'); ?>
    </div>
</footer>

</div>

<script>
    // Function to set the current date and time
    function setToday() {
        var now = new Date();
        var year = now.getFullYear();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var hours = now.getHours().toString().padStart(2, '0');
        var minutes = now.getMinutes().toString().padStart(2, '0');
        
        var datetime = year + '-' + month + '-' + day + 'T' + hours + ':' + minutes ;
        document.getElementById("C_StockInDate").value = datetime;

        // Focus back on the input field to close the picker immediately after setting the value
        document.getElementById("C_StockInDate").focus();
    }
</script>

</body>
</html>
