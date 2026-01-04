<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        // สมัครเสร็จแล้ว แสดงข้อความแจ้งเตือนและเปลี่ยนไปหน้า login
        echo "<script>
                alert('Registration successful!');
                window.location.href = 'login.php';
              </script>";
        exit();  // ใช้ exit() เพื่อหยุดการทำงานหลังจากที่แจ้งเตือนแล้ว
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-image: url('r.webp');  /* ตรวจสอบพาธของไฟล์ภาพ */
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

        .message {
            color: #f44336;
            margin-top: 10px;
        }

    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2>Register</h2>
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <button type="submit">Register</button>
        </form>

        <?php if (isset($message)) { echo "<div class='message'>$message</div>"; } ?>
    </div>
</div>

</body>
</html>
