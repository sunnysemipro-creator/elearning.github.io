<?php
session_start();

// ตรวจสอบสิทธิ์
if (!isset($_SESSION['user_id']) || !check_if_admin($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

function check_if_admin($user_id) {
    include('config.php');
    $sql = "SELECT role FROM users WHERE id = $user_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['role'] == 'admin';
    }
    return false;
}

include('config.php');

// ตรวจสอบว่ามีการส่งฟอร์ม
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link']; // รับค่า link

    // คำสั่ง SQL สำหรับเพิ่มข้อมูลบทเรียนใหม่
    $sql = "INSERT INTO lessons (title, description, link) VALUES ('$title', '$description', '$link')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('บทเรียนถูกเพิ่มเรียบร้อยแล้ว');</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มบทเรียนใหม่</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        header {
            background: linear-gradient(135deg, #0056b3, #003d82);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .container {
            padding: 30px;
            max-width: 800px;
            margin: 30px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 18px;
            margin-bottom: 8px;
            color: #444;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus, textarea:focus {
            border-color: #0056b3;
        }

        button {
            background-color: #0056b3;
            color: white;
            padding: 12px 30px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        button:hover {
            background-color: #003d82;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: white;
            font-size: 14px;
        }

        .form-group button {
            width: auto;
            margin-top: 20px;
        }

        .form-group button.submit {
            background-color: #28a745;
        }

        .form-group button.submit:hover {
            background-color: #218838;
        }

        .form-group button.show {
            background-color: #17a2b8;
        }

        .form-group button.show:hover {
            background-color: #138496;
        }

        /* ปุ่มกลับ */
        .back-button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin-top: 20px;
        }

        .back-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<header>
    เพิ่มบทเรียนใหม่
</header>

<div class="container">
    <h2>กรุณากรอกข้อมูลบทเรียน</h2>
    <form action="admin_add_lesson.php" method="POST">
        <div class="form-group">
            <label for="title">ชื่อบทเรียน</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">คำอธิบายบทเรียน</label>
            <textarea id="description" name="description" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="link">ลิงก์เข้าสู่บทเรียน</label>
            <input type="text" id="link" name="link" required>
        </div>

        <div class="form-group">
            <button type="submit" class="submit">เพิ่มบทเรียน</button>
        </div>
    </form>

    <!-- ปุ่มแสดงเนื้อหาของบทเรียน -->
    <div class="form-group">
        <form method="POST" action="admin_lessons.php">
            <button type="submit" class="show">แสดงเนื้อหาบทเรียน</button>
        </form>
    </div>

    <!-- ปุ่มกลับไปยังหน้าแอดมิน -->
    <a href="admin.php" class="back-button">กลับไปที่หน้าแอดมิน</a>
</div>

<footer>
    <p>&copy; 2025 เว็บไซต์การศึกษา | จัดทำโดย นายภูวฤทธิ์ บุญรื่น</p>
</footer>

</body>
</html>
