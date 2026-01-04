<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include('config.php');

$currentPage = basename($_SERVER['PHP_SELF']);

// ดึงข้อมูลผู้ใช้ (สมมติตาราง users มี field: first_name, last_name, student_id, class_level, username)
$user_id = $_SESSION['user_id'];
$sql_user = "SELECT first_name, last_name, student_id, class_level, username FROM users WHERE id = $user_id";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// ถ้ายังไม่มีข้อมูลส่วนตัว ให้ default
if (!$user) {
    $user = ['first_name' => '', 'last_name' => '', 'student_id' => '', 'class_level' => '', 'username' => $_SESSION['user_name'] ?? 'ผู้ใช้'];
}

// ดึงคะแนน (สมมติมี lesson_id = 1 หรือหลายอัน)
$sql_scores = "SELECT pre_test_score, post_test_score FROM scores WHERE user_id = $user_id AND lesson_id = 1"; // ปรับตามจริง
$result_scores = $conn->query($sql_scores);
$scores = $result_scores->fetch_assoc() ?? ['pre_test_score' => 0, 'post_test_score' => 0];

$pre_score = $scores['pre_test_score'] ?? 0;
$post_score = $scores['post_test_score'] ?? 0;
$overall_progress = max($pre_score, $post_score) / 10 * 100; // หรือ logic อื่น

// Update ข้อมูลเมื่อส่ง form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $student_id = trim($_POST['student_id']);
    $class_level = trim($_POST['class_level']);

    $full_name = $first_name . ' ' . $last_name;
    $_SESSION['user_name'] = $full_name; // update session เพื่อแสดงใน home

    $update_sql = "UPDATE users SET first_name = ?, last_name = ?, student_id = ?, class_level = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $first_name, $last_name, $student_id, $class_level, $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ - บทเรียนออนไลน์</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Kanit',sans-serif;background:#f8f9fa;color:#1d3557;line-height:1.7;min-height:100vh;display:flex;flex-direction:column;}
        a{color:#ff6a00;text-decoration:none;transition:.3s;}
        a:hover{color:#e63946;}
        header{position:sticky;top:0;z-index:1000;padding:20px 40px;display:flex;align-items:center;justify-content:space-between;background:transparent;}
        .logo-link{text-decoration:none;color:inherit;display:flex;align-items:center;gap:12px;font-size:24px;font-weight:900;transition:.3s;}
        .logo-link:hover{opacity:0.9;transform:scale(1.03);}
        .logo-badge{width:46px;height:46px;border-radius:14px;background:#ff6a00;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:20px;}
        nav{display:flex;gap:8px;padding:12px;background:#ffffff;border-radius:999px;box-shadow:0 12px 30px rgba(0,0,0,.12);}
        nav a{font-weight:600;font-size:16px;padding:12px 20px;border-radius:999px;transition:.3s;}
        nav a:hover{background:#f0f0f0;transform:translateY(-2px);}
        nav a.active{background:#000;color:#fff;}
        nav a.logout{color:#ff3d00;font-weight:800;}
        .menu-toggle{display:none;font-size:28px;cursor:pointer;color:#000;}
        @media(max-width:900px){.menu-toggle{display:block;}nav{position:absolute;top:100%;right:20px;flex-direction:column;width:260px;display:none;border-radius:24px;box-shadow:0 15px 40px rgba(0,0,0,.2);}nav.show{display:flex;}nav a{text-align:center;}}

        .profile-hero{background:linear-gradient(to right,rgb(229,232,171),#f1faee);padding:100px 40px;text-align:center;}
        .profile-hero h1{font-size:42px;font-weight:900;margin-bottom:20px;color:#1d3557;}
        .profile-hero p{font-size:20px;max-width:800px;margin:auto;color:#333;}

        .profile-container{max-width:1200px;margin:auto;padding:60px 40px;display:grid;grid-template-columns:1fr 2fr;gap:50px;flex:1;}
        @media(max-width:900px){.profile-container{grid-template-columns:1fr;padding:40px 20px;gap:30px;}}
        .profile-sidebar{background:#fff;border-radius:20px;padding:40px;box-shadow:0 15px 40px rgba(0,0,0,.12);text-align:center;}
        .avatar{width:150px;height:150px;border-radius:50%;background:#ff6a00;color:#fff;display:flex;align-items:center;justify-content:center;font-size:60px;font-weight:900;margin:0 auto 30px;box-shadow:0 10px 30px rgba(255,106,0,.2);}
        .profile-sidebar h2{font-size:28px;margin-bottom:20px;}
        .profile-details strong{display:block;font-size:18px;color:#666;margin-bottom:8px;}
        .profile-details span{font-size:22px;font-weight:600;display:block;margin-bottom:20px;}

        .profile-main{background:#fff;border-radius:20px;padding:40px;box-shadow:0 15px 40px rgba(0,0,0,.12);}
        .profile-main h2{font-size:28px;margin-bottom:30px;}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:25px;}
        @media(max-width:600px){.form-grid{grid-template-columns:1fr;}}
        .form-group label{display:block;margin-bottom:10px;font-weight:600;font-size:18px;}
        .form-group input{width:100%;padding:16px;border:1px solid #ddd;border-radius:12px;font-size:16px;transition:.3s;}
        .form-group input:focus{border-color:#ff6a00;outline:none;box-shadow:0 0 0 3px rgba(255,106,0,.1);}
        .form-actions{text-align:center;margin-top:40px;}
        .form-actions button{padding:18px 60px;background:#ff6a00;color:#fff;font-size:18px;font-weight:700;border:none;border-radius:12px;cursor:pointer;transition:.3s;}
        .form-actions button:hover{background:#e63946;transform:translateY(-5px);}

        .progress-overview{grid-column:1/-1;margin-top:50px;}
        .progress-overview h2{font-size:28px;margin-bottom:30px;text-align:center;}
        .progress-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;}
        .progress-card{background:#f8f9fa;padding:30px;border-radius:20px;text-align:center;box-shadow:0 8px 25px rgba(0,0,0,.05);}
        .progress-card h3{font-size:22px;margin-bottom:20px;}
        .progress-circle{width:160px;height:160px;border-radius:50%;background:conic-gradient(#ff6a00 0% var(--progress), #f0f0f0 var(--progress));display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 20px;position:relative;}
        .progress-circle::before{content:'';position:absolute;width:130px;height:130px;background:#fff;border-radius:50%;}
        .progress-circle span{font-size:40px;font-weight:900;color:#1d3557;position:relative;z-index:1;}
        .progress-circle small{font-size:20px;color:#666;position:relative;z-index:1;}

        .modern-footer{background:#ffffff;padding:100px 40px 40px;border-top:1px solid rgba(0,0,0,.08);}
        /* footer เดียวกันจาก home */
    </style>
</head>
<body>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({duration:1000,easing:'ease-out-quart',once:true});
        function toggleMenu(){document.getElementById("mainNav").classList.toggle("show");}
    </script>

    <header data-aos="fade-down">
        <a href="home.php" class="logo-link"><div class="logo-badge">V</div>บทเรียนออนไลน์</a>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <nav id="mainNav">
            <a href="pre-test.php">ก่อนเรียน</a>
            <a href="lesson.php">บทเรียน</a>
            <a href="post-test.php">หลังเรียน</a>
            <a href="profile.php" class="active">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="profile-hero" data-aos="fade-up">
        <h1>โปรไฟล์ของคุณ</h1>
        <p>จัดการข้อมูลส่วนตัวและติดตามความคืบหน้าการเรียนรู้</p>
    </section>

    <div class="profile-container">
        <div class="profile-sidebar" data-aos="fade-right" data-aos-delay="200">
            <div class="avatar"><?= strtoupper(substr($user['first_name'], 0, 1)) ?: 'U' ?></div>
            <h2><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name'] ?: $_SESSION['user_name']) ?></h2>
            <div class="profile-details">
                <strong>เลขที่</strong>
                <span><?= htmlspecialchars($user['student_id'] ?: 'ยังไม่ได้กรอก') ?></span>
                <strong>ชั้นเรียน</strong>
                <span><?= htmlspecialchars($user['class_level'] ?: 'ยังไม่ได้กรอก') ?></span>
            </div>
        </div>

        <div class="profile-main" data-aos="fade-left" data-aos-delay="400">
            <h2>แก้ไขข้อมูลส่วนตัว</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ชื่อ</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>นามสกุล</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>เลขที่</label>
                        <input type="text" name="student_id" value="<?= htmlspecialchars($user['student_id'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>ชั้นเรียน</label>
                        <input type="text" name="class_level" value="<?= htmlspecialchars($user['class_level'] ?? '') ?>" placeholder="เช่น ม.4/1" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit">บันทึกข้อมูล</button>
                </div>
            </form>

            <div class="progress-overview">
                <h2>ความคืบหน้าการเรียน</h2>
                <div class="progress-cards">
                    <div class="progress-card">
                        <h3>แบบทดสอบก่อนเรียน</h3>
                        <div class="progress-circle" style="--progress: <?= $pre_score / 10 * 100 ?>%;">
                            <span><?= $pre_score ?></span>
                            <small>/10</small>
                        </div>
                    </div>
                    <div class="progress-card">
                        <h3>แบบทดสอบหลังเรียน</h3>
                        <div class="progress-circle" style="--progress: <?= $post_score / 10 * 100 ?>%;">
                            <span><?= $post_score ?></span>
                            <small>/10</small>
                        </div>
                    </div>
                    <div class="progress-card">
                        <h3>ความคืบหน้าทั้งหมด</h3>
                        <div class="progress-circle" style="--progress: <?= $overall_progress ?>%;">
                            <span><?= number_format($overall_progress, 0) ?>%</span>
                            <small>เสร็จสิ้น</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="modern-footer" data-aos="fade-up">
        <div class="footer-container">
            <div class="footer-section brand">
                <h2>บทเรียนออนไลน์</h2>
                <p class="footer-desc">แพลตฟอร์มการเรียนรู้ดิจิทัล เพื่อพัฒนาทักษะแห่งอนาคต</p>
            </div>
            <div class="footer-section">
                <h3>เมนู</h3>
                <ul class="footer-links">
                    <li><a href="#">ช่วยเหลือ</a></li>
                    <li><a href="#">ติดต่อเรา</a></li>
                    <li><a href="#">บล็อก</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>ติดตามเรา</h3>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><img src="f1.png" alt="Facebook"></a>
                </div>
            </div>
            <div class="footer-section newsletter">
                <h3>สมัครรับข่าวสาร</h3>
                <form class="newsletter-form">
                    <input type="email" placeholder="กรอกอีเมลของคุณ" required>
                    <button type="submit">สมัคร</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y'); ?> บทเรียนออนไลน์ ภูวฤทธิ์ สงวนลิขสิทธิ์</p>
        </div>
    </footer>
</body>
</html>