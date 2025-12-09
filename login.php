<?php
// เชื่อมต่อฐานข้อมูล
include('Chi_conn.php');
session_start();

// ฟังก์ชันสำหรับการเข้าสู่ระบบ
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        header("Location: home.php"); // เปลี่ยนไปหน้าหลักหลังจากล็อกอิน
        exit;
    } else {
        $login_error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;700&display=swap');

    body {
      background-color:rgb(255, 255, 255);
      margin: 0;
      font-family: 'Barlow', sans-serif;
      color: #fff;
    }

    .container {
      margin: 20px auto;
      max-width: 400px;
      background-color:rgb(255, 255, 255);
      border: 2px solid #3bb371;
      text-align: center;
      border-radius: 10px;
      box-shadow: 0 0 15px #3bb371;
      padding: 20px;
    }

    h1 {
      font-size: 24px;
      font-weight: bold;
      color: #3bb371;
      text-shadow: 0 0 10px #3bb371;
      margin-bottom: 20px;
    }

    form input {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid#3bb371;
      border-radius: 5px;
      background-color: #121212;
      color: #fff;
      font-size: 16px;
    }

    form button {
      width: 95%;
      padding: 10px;
      background-color: #3bb371;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      text-shadow: 0 0 5px #fff;
      margin-top: 10px;
    }

    form button:hover {
      background-color: #3bb371;
    }

    a button {
      width: 95%;
      padding: 10px;
      background-color: #09A3D5;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      text-shadow: 0 0 5px #fff;
      margin-top: 10px;
    }

    a button:hover {
      background-color: #09A3D5;
    }

    p {
      margin-top: 20px;
      font-size: 14px;
      color: #121212;
    }
  </style>
</head>
<body>

    <div class="container">
        <h1>Login</h1>

        <?php if (isset($login_error)): ?>
            <div class="error-message"><?php echo $login_error; ?></div>
        <?php endif; ?>

        <!-- ฟอร์ม Login -->
        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username or Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <!-- ปุ่มสำหรับไปหน้าสมัครบัญชี -->
        <p>Don't have an account?</p>
        <a href="register.php">
            <button style="margin-top: 20px;">Register</button>
        </a>
    </div>
</body>
</html>
