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

// คำนวณคะแนนเฉลี่ยก่อนเรียน
$sql_pre = "SELECT AVG(score) AS avg_pre FROM test_results WHERE test_type = 'pre'";
$result_pre = $conn->query($sql_pre);
$avg_pre = 0;

if ($result_pre && $row_pre = $result_pre->fetch_assoc()) {
    $avg_pre = round($row_pre['avg_pre'], 2);
}

// คำนวณคะแนนเฉลี่ยหลังเรียน
$sql_post = "SELECT AVG(score) AS avg_post FROM test_results WHERE test_type = 'post'";
$result_post = $conn->query($sql_post);
$avg_post = 0;

if ($result_post && $row_post = $result_post->fetch_assoc()) {
    $avg_post = round($row_post['avg_post'], 2);
}

// คำนวณจำนวนผู้ใช้
$sql_users = "SELECT COUNT(*) AS user_count FROM users";
$result_users = $conn->query($sql_users);
$user_count = 0;

if ($result_users && $row_users = $result_users->fetch_assoc()) {
    $user_count = $row_users['user_count'];
}

// คำนวณจำนวนบทเรียน
$sql_lessons = "SELECT COUNT(*) AS lesson_count FROM lessons";
$result_lessons = $conn->query($sql_lessons);
$lesson_count = 0;

if ($result_lessons && $row_lessons = $result_lessons->fetch_assoc()) {
    $lesson_count = $row_lessons['lesson_count'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้า ADMIN</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #2c3e50;
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 24px;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            margin: 0 15px;
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #34495e;
        }

        nav a:hover {
            background-color: #1abc9c;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 28px;
            color: #16a085;
            font-weight: bold;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>หน้าผู้ดูแลระบบ</h1>
    <nav>
        <a href="admin_users.php">จัดการผู้ใช้</a>
        <a href="admin_add_lesson.php">บทเรียน</a>
        <a href="admin_reports.php">รายงานผล</a>
        <a href="logout.php">ออกจากระบบ</a>
    </nav>
</header>

<div class="container">
    <div class="dashboard">
        <div class="card">
            <h3>จำนวนผู้ใช้</h3>
            <p><?php echo $user_count; ?></p>
        </div>
        <div class="card">
            <h3>บทเรียน</h3>
            <p><?php echo $lesson_count; ?></p>
        </div>
        <div class="card">
            <h3>คะแนนเฉลี่ยก่อนเรียน</h3>
            <p><?php echo $avg_pre; ?></p>
        </div>
        <div class="card">
            <h3>คะแนนเฉลี่ยหลังเรียน</h3>
            <p><?php echo $avg_post; ?></p>
        </div>
    </div>
</div>

<footer>
    &copy; <?php echo date('Y'); ?> ระบบการเรียนออนไลน์
</footer>

</body>
</html>
