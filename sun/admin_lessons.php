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

// ลบบทเรียน
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM lessons WHERE id = $delete_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('บทเรียนถูกลบเรียบร้อยแล้ว'); window.location.href='admin_lessons.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการลบบทเรียน');</script>";
    }
}

// ดึงข้อมูลบทเรียนทั้งหมด
$result = $conn->query("SELECT * FROM lessons");

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการบทเรียน</title>
    <style>
        body { 
            font-family: 'Sarabun', sans-serif; 
            padding: 20px; 
            background: #f4f6f8; 
            margin: 0; 
        }
        h1 { 
            text-align: center; 
            font-size: 32px; 
            color: #0056b3; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            padding: 12px; 
            border: 1px solid #ccc; 
            text-align: left; 
        }
        th { 
            background-color: #0056b3; 
            color: white; 
        }
        a.button { 
            padding: 6px 12px; 
            background: #0056b3; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            display: inline-block; 
            width: auto; 
            text-align: center;
        }
        a.button:hover { 
            background: #003d82; 
        }
        a.button.delete { 
            background: #dc3545; 
        }
        a.button.delete:hover { 
            background: #c82333; 
        }
        .container { 
            width: 90%; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        footer { 
            text-align: center; 
            padding: 20px; 
            background: #222; 
            color: white; 
            font-size: 14px; 
            margin-top: 40px; 
        }
        .back-button { 
            padding: 10px 20px; 
            background: #28a745; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            display: inline-block; 
            margin-bottom: 20px; 
        }
        .back-button:hover { 
            background: #218838; 
        }
        .button-group {
            display: flex;
            gap: 10px; /* เพิ่มระยะห่างระหว่างปุ่ม */
            justify-content: flex-start; /* จัดตำแหน่งปุ่มให้เริ่มจากซ้าย */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>รายการบทเรียนทั้งหมด</h1>

        <!-- ปุ่มกลับ -->
        <a href="admin_add_lesson.php" class="back-button">กลับไปที่แดชบอร์ด</a>

        <!-- ตารางแสดงข้อมูลบทเรียน -->
        <table>
            <thead>
                <tr>
                    <th>ชื่อบทเรียน</th>
                    <th>คำอธิบาย</th>
                    <th>ลิงก์</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><a href="<?= htmlspecialchars($row['link']) ?>" target="_blank">เข้าสู่บทเรียน</a></td>
                    <td>
                        <div class="button-group">
                            <a class="button" href="admin_edit_lesson.php?id=<?= $row['id'] ?>">แก้ไข</a>
                            <a class="button delete" href="admin_lessons.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบบทเรียนนี้?')">ลบ</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; 2025 เว็บไซต์การศึกษา | จัดทำโดย นายภูวฤทธิ์ บุญรื่น</p>
    </footer>
</body>
</html>
