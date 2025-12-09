<?php
// เชื่อมต่อฐานข้อมูล
include('Chi_conn.php');

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // ตรวจสอบรหัสผ่านและเงื่อนไข
    if ($password !== $confirm_password) {
        $register_error = "Passwords do not match!";
    } else {
        $sql_check_user = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $result_check = mysqli_query($conn, $sql_check_user);

        if (mysqli_num_rows($result_check) > 0) {
            $register_error = "Username or Email already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql_register = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

            if (mysqli_query($conn, $sql_register)) {
                $register_success = "Registration successful! You can now log in.";
                header("Location: login.php"); // ย้อนกลับไปหน้า Login หลังจากสมัครเสร็จ
                exit;
            } else {
                $register_error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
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
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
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
      border: 1px solid #3bb371;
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
      background-color: #7734DB;
    }

    a button {
      width: 95%;
      padding: 10px;
      background-color: #0ABDE3;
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
        <h1>Register</h1>

        <?php if (isset($register_error)): ?>
            <div class="error-message"><?php echo $register_error; ?></div>
        <?php endif; ?>

        <!-- ฟอร์ม Register -->
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="register">Register</button>
        </form>

        <!-- ปุ่มสำหรับกลับไปหน้า Login -->
        <p>Already have an account?</p>
        <a href="login.php">
            <button style="margin-top: 20px;">Back to Login</button>
        </a>
    </div>
</body>
</html>
