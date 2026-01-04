<?php
session_start();
include('config.php');

// ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['user_id']) || !check_if_admin($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ฟังก์ชันตรวจสอบสิทธิ์การเป็นแอดมิน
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

// ตรวจสอบว่าได้รับ ID ของบทเรียนที่ต้องการแก้ไขหรือไม่
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "บทเรียนไม่ถูกต้อง";
    exit;
}

// ดึงข้อมูลบทเรียนจากฐานข้อมูล
$result = $conn->query("SELECT * FROM lessons WHERE id = $id");
if ($result->num_rows == 0) {
    echo "ไม่พบบทเรียนที่ต้องการแก้ไข";
    exit;
}

$lesson = $result->fetch_assoc();

// ตรวจสอบว่ามีการส่งข้อมูลมาเพื่อแก้ไขหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];

    // คำสั่ง SQL สำหรับอัปเดตข้อมูลบทเรียน
    $sql = "UPDATE lessons SET title='$title', description='$description', link='$link' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('อัปเดตข้อมูลบทเรียนเรียบร้อยแล้ว');
                window.location.href = 'admin_lessons.php'; // รีไดเรกต์ไปยังหน้ารายการบทเรียน
              </script>";
        exit;
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการอัปเดต: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขบทเรียน</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: #f4f6f8;
            padding: 20px;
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
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            font-size: 18px;
            margin-bottom: 8px;
            color: #444;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
            margin-bottom: 20px;
        }

        input:focus, textarea:focus {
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

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }

        .back-button:hover {
            background: #0056b3;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: white;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    แก้ไขบทเรียน
</header>

<div class="container">
    <h1>แก้ไขข้อมูลบทเรียน</h1>

    <!-- ฟอร์มแก้ไขบทเรียน -->
    <form method="POST">
        <label for="title">ชื่อบทเรียน</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($lesson['title']) ?>" required>

        <label for="description">คำอธิบายบทเรียน</label>
        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($lesson['description']) ?></textarea>

        <label for="link">ลิงก์เข้าสู่บทเรียน</label>
        <input type="text" id="link" name="link" value="<?= htmlspecialchars($lesson['link']) ?>" required>

        <button type="submit">บันทึกการแก้ไข</button>
    </form>

    <!-- ปุ่มกลับไปยังหน้ารายการบทเรียน -->
    <a href="admin_lessons.php" class="back-button">กลับไปที่รายการบทเรียน</a>
</div>

<footer>
    <p>&copy; 2025 เว็บไซต์การศึกษา | จัดทำโดย นายภูวฤทธิ์ บุญรื่น</p>
</footer>

</body>
</html>
