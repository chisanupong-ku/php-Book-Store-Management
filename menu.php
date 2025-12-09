<style>
    body {
        font-family: "Agency FB", sans-serif;
    }

    .menu {
        background-color: #3bb371;
        display: flex;
        justify-content: space-between; /* จัด Home ซ้ายสุด, เมนูอื่นขวาสุด */
        align-items: center;
        padding: 10px 20px;
        max-width: 1600px; /* จำกัดความกว้าง */
        width: 100%;
        margin: auto; /* จัดให้อยู่กึ่งกลาง */
        left: 0;
        right: 0;
        position: absolute;
        top: 0;
        box-shadow: 0px 0px 0px rgb(247, 246, 246);
    }
    .menu .home {
        display: flex;
        align-items: center;
    }
    .menu .home img {
        width: 80px;
        height: 80px;
    }
    .menu .links {
        display: flex;
        gap: 10px;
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
        background-color: #ccc;
    }
</style>

<div class="menu">
    <!-- Home Icon (อยู่ซ้ายสุด) -->
    <div class="home">
        <a href="home.php">
            <img src="ShopLogo2.jpg" alt="Home">
        </a>
    </div>

    <!-- เมนูอื่นๆ (อยู่ขวาสุด) -->
    <div class="links">
        <a href="showpro.php">Show Products</a>
        <a href="searching.php">Search</a>
        <a href="add_pro.php">Add Product</a>
        <a href="editpro.php">Edit Product</a>
        <a href="delete.php">Delete</a>
        <a href="about.php">About</a>
        <a href="login.php">Logout</a>
    </div>
</div>
