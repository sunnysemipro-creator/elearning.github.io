<?php
include('config.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];  // เปลี่ยนจาก email เป็น username
    $password = $_POST['password'];

    // ตรวจสอบว่าเป็น admin หรือไม่
    if ($username == 'admin') {
        // ดึงข้อมูลของแอดมินจากฐานข้อมูล
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // ตรวจสอบรหัสผ่านที่ถูกเข้ารหัส
            if (password_verify($password, $row['password'])) {
                // ถ้าเป็น admin ให้เข้าสู่หน้า admin
                $_SESSION['user_id'] = $row['id']; // กำหนด session ให้กับ admin
                header("Location: admin.php");
                exit();
            } else {
                echo "Invalid password!";
            }
        } else {
            echo "No admin found with that username!";
        }
    } else {
        // ถ้าไม่ใช่ admin ตรวจสอบจากชื่อผู้ใช้ (username) และรหัสผ่านในฐานข้อมูล
        $sql = "SELECT * FROM users WHERE username='$username'";  // ใช้ username แทน email
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];

                // ตรวจสอบว่าเป็น admin หรือไม่
                if ($row['role'] == 'admin') {
                    // ถ้าเป็น admin, ไปหน้า admin
                    header("Location: admin.php");
                } else {
                    // ถ้าเป็น user, ไปหน้า home
                    header("Location: home.php");
                }
            } else {
                echo "Invalid password!";
            }
        } else {
            echo "No user found with that username!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-image: url('bg.png');  /* ตรวจสอบพาธของไฟล์ภาพ */
            background-size: cover;
            background-position: center;
            font-family: 'Poppins', sans-serif;
            color: white;
            margin: 0;
            padding: 0;
            animation: moveBackground 10s linear infinite; /* เพิ่มการเคลื่อนไหวให้ภาพพื้นหลัง */
            transition: background-color 0.3s ease-in-out;
        }

        @keyframes moveBackground {
            0% { background-position: center; }
            50% { background-position: right; }
            100% { background-position: center; }
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            backdrop-filter: blur(10px); /* เพิ่มความเบลอ */
            position: relative;
            transition: opacity 0.5s ease; /* เพิ่มการเปลี่ยนแปลง opacity */
        }

        /* เมื่อเมาส์วางที่ฟอร์ม จะทำให้พื้นหลังค่อยๆ ชัด */
        .container:hover {
            opacity: 0.8; 
        }

        .form-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 40px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* เพิ่มเงาให้ฟอร์ม */
            transition: transform 0.3s ease-in-out;
        }

        .form-container:hover {
            transform: translateY(-10px); /* เอฟเฟกต์การยกฟอร์มเมื่อวางเมาส์ */
        }

        h2 {
            color: #fff;
            margin-bottom: 20px;
            font-weight: 600;
        }

        label {
            color: #fff;
            display: block;
            margin: 15px 0 5px;
            font-weight: 400;
            font-size: 16px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            background: #333;
            color: #fff;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            background-color: #2196F3; /* สีปุ่ม register */
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .register-btn:hover {
            background-color: #1976D2;
        }

        .message {
            color: #f44336;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2>Login</h2>
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <button type="submit">Login</button>
        </form>

        <a href="register.php">
            <button class="register-btn">Register</button>
        </a>

        <?php if (isset($message)) { echo "<div class='message'>$message</div>"; } ?>
    </div>
</div>

</body>
</html>
