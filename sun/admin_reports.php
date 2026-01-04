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

// ดึงข้อมูลคะแนนของผู้เรียนทั้งหมด
$sql = "SELECT users.username, lessons.title, scores.pre_test_score, scores.post_test_score 
        FROM scores 
        JOIN users ON scores.user_id = users.id
        JOIN lessons ON scores.lesson_id = lessons.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานคะแนนของผู้เรียน</title>
    <style>
        body { font-family: 'Sarabun', sans-serif; padding: 20px; background: #f4f6f8; margin: 0; }
        h1 { text-align: center; font-size: 32px; color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #0056b3; color: white; }
        .container { width: 90%; max-width: 1200px; margin: 0 auto; }
        footer { text-align: center; padding: 20px; background: #222; color: white; font-size: 14px; margin-top: 40px; }
        .back-button { padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 6px; display: inline-block; margin-bottom: 20px; }
        .back-button:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <h1>รายงานคะแนนของผู้เรียน</h1>

        <!-- ปุ่มกลับ -->
        <a href="admin.php" class="back-button">กลับไปที่แดชบอร์ด</a>

        <!-- ตารางแสดงข้อมูลคะแนน -->
        <table>
            <thead>
                <tr>
                    <th>ชื่อผู้เรียน</th>
                    <th>ชื่อบทเรียน</th>
                    <th>คะแนนก่อนเรียน</th>
                    <th>คะแนนหลังเรียน</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= is_numeric($row['pre_test_score']) ? $row['pre_test_score'] : '-' ?></td>
                            <td><?= is_numeric($row['post_test_score']) ? $row['post_test_score'] : '-' ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align: center;">ไม่มีข้อมูลคะแนนที่จะแสดง</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; 2025 เว็บไซต์การศึกษา | จัดทำโดย นายภูวฤทธิ์ บุญรื่น</p>
    </footer>
</body>
</html>
