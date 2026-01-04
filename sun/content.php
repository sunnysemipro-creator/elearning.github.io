<?php
include('config.php');

// ตรวจสอบว่าได้ส่ง id มาหรือไม่
$lesson_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ดึงเนื้อหาบทเรียนจากฐานข้อมูล
$sql = "SELECT * FROM lessons WHERE id = $lesson_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $lesson = $result->fetch_assoc();
} else {
    echo "ไม่พบเนื้อหาของบทเรียนนี้";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($lesson['title']); ?></title>
</head>
<body>
    <h1><?php echo htmlspecialchars($lesson['title']); ?></h1>
    <p><?php echo nl2br(htmlspecialchars($lesson['content'])); ?></p>
    <a href="lesson_detail.php?id=<?php echo $lesson_id; ?>">🔙 กลับ</a>
</body>
</html>
