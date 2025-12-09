<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Stock Management System</title>
    <style>
        body {
            background-color: #FFFFFF;
            margin: 0;
            font-family: "Agency FB", sans-serif;
            font-size:26px;
        }
        .container {
            max-width: 1800px;
            margin: 0 auto;
            background-color: #FFFFFF;
            text-align: center;
            padding-bottom: 20px;
        }
        .header {
            height: 320px;
    background: url('Welcome3.jpg') no-repeat center center;
    background-size: cover;
    margin-top: 10px;
        }
        .title {
            padding: 20px;
        }
        .menu {
            padding: 10px;
        }
        .content {
    padding: 20px;
    background-color: #FFFFFF;
    margin: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgb(255, 255, 255);
}
    </style>
</head>
<body>

<div class="container">
<?php include('menu.php'); ?>
    <div class="header"></div>
    <div class="title">
        <h1></h1>
    </div>
    <div class="menu">
        <style>
    .menu {
        background-color: #3bb371; /* เปลี่ยนสีเมนู */
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    width: 100%;
    color: white;
    position: relative;
    }
    .menu a {
        text-decoration: none;
        color: #FFFFFF;
        font-weight: bold;
        padding:8px 15px;
        font-family: "Agency FB", sans-serif;
        font-size: 30px;
        transition: background-color 0.3s;
    }
    .menu a:hover {
        background-color: #666;
        border-color: white;
    }
</style>

    </div>
     <div class="content">
        <p>
        Looking for a good book but don’t have time to visit a store? No worries! Bookshop24hr is open 24/7, so you can shop for your favorite reads anytime, anywhere—just a click away!
        </p>
</div>

</body>
</html>