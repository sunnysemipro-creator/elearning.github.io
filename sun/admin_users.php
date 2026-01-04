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

// ดึงข้อมูลผู้ใช้งานทั้งหมด
$result = $conn->query("SELECT * FROM users");

// ลบผู้ใช้
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM users WHERE id = $delete_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('ผู้ใช้ถูกลบเรียบร้อยแล้ว'); window.location.href='admin_users.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการลบผู้ใช้');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการผู้ใช้งาน</title>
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
        vertical-align: middle;
    }

    th {
        background-color: #0056b3;
        color: white;
    }

    a.button {
        display: inline-block;
        padding: 8px 14px;
        background: #0056b3;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease-in-out;
        text-align: center;
        min-width: 70px;
    }

    a.button:hover {
        background: #003d82;
    }

    a.button.delete {
        background: linear-gradient(to right, #ff4b2b, #ff416c);
        color: white;
        border: none;
        font-weight: bold;
    }

    a.button.delete:hover {
        background: linear-gradient(to right, #e60023, #ff0033);
        transform: scale(1.05);
    }

    td a.button.delete {
        display: inline-block;
        width: 100%;
        box-sizing: border-box;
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
        font-size: 15px;
    }

    .back-button:hover {
        background: #218838;
    }
</style>

</head>
<body>
    <div class="container">
        <h1>รายการผู้ใช้งานทั้งหมด</h1>

        <!-- ปุ่มกลับ -->
        <a href="admin.php" class="back-button">กลับไปที่แดชบอร์ด</a>

        <!-- ตารางแสดงข้อมูลผู้ใช้งาน -->
        <table>
            <thead>
                <tr>
                    <th>ชื่อผู้ใช้</th>
                    <th>อีเมล</th>
                    <th>บทบาท</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td>
    <a class="button delete" href="admin_users.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้?')">
         ลบ
    </a>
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
