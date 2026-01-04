<?php
session_start();

// ตรวจสอบว่า user เป็น admin หรือไม่
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    echo "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    exit();
}

// ตรวจสอบการอัพโหลดไฟล์
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["pdf_file"])) {
    // กำหนดที่เก็บไฟล์
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["pdf_file"]["name"]);
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // ตรวจสอบประเภทไฟล์
    if ($fileType != "pdf") {
        echo "ขออภัย! อนุญาตให้อัพโหลดเฉพาะไฟล์ PDF เท่านั้น.";
    } else {
        // อัพโหลดไฟล์ไปยังโฟลเดอร์
        if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $targetFile)) {
            echo "ไฟล์ " . basename($_FILES["pdf_file"]["name"]) . " ได้ถูกอัพโหลดเรียบร้อยแล้ว.";
        } else {
            echo "ขออภัย! เกิดข้อผิดพลาดในการอัพโหลดไฟล์.";
        }
    }
}
?>
