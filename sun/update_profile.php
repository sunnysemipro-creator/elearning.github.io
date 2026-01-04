<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['user_name']); // รับค่าจากฟอร์ม

    if (!empty($new_name)) {
        $_SESSION['user_name'] = $new_name; // เซฟชื่อใหม่ใน session
    }
}

// เสร็จแล้วกลับไปหน้าแรก
header("Location: home.php");
exit;
?>
