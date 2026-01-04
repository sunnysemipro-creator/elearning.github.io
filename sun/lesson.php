<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include('config.php');  // เชื่อมต่อกับฐานข้อมูล

$currentPage = basename($_SERVER['PHP_SELF']);

// ดึงข้อมูลบทเรียนจากตาราง lessons
$sql = "SELECT * FROM lessons ORDER BY id ASC";  // เรียงลำดับถ้ามี
$result = $conn->query($sql);

$lessons = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lessons[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="รายการบทเรียนออนไลน์ - พัฒนาทักษะดิจิทัลและการจัดการสินทรัพย์">
    <title>บทเรียน - บทเรียนออนไลน์</title>

    <!-- Google Font Kanit -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{
            font-family:'Kanit',sans-serif;
            background:#f8f9fa;
            color:#1d3557;
            line-height:1.7;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }
        a{
            color:#ff6a00;
            text-decoration:none;
            transition:.3s;
        }
        a:hover{
            color:#e63946;
            text-decoration:underline;
        }

        /* Header เดียวกับ home.php */
        header{
            position:sticky;
            top:0;
            z-index:1000;
            padding:20px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            background:transparent;
        }
        .logo-link{
            text-decoration:none;
            color:inherit;
            display:flex;
            align-items:center;
            gap:12px;
            font-size:24px;
            font-weight:900;
            transition:.3s;
        }
        .logo-link:hover{opacity:0.9;transform:scale(1.03);}
        .logo-badge{
            width:46px;height:46px;border-radius:14px;background:#ff6a00;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:20px;
        }
        nav{
            display:flex;
            gap:8px;
            padding:12px;
            background:#ffffff;
            border-radius:999px;
            box-shadow:0 12px 30px rgba(0,0,0,.12);
        }
        nav a{
            font-weight:600;
            font-size:16px;
            padding:12px 20px;
            border-radius:999px;
            transition:.3s;
        }
        nav a:hover{
            background:#f0f0f0;
            transform:translateY(-2px);
        }
        nav a.active{
            background:#000;
            color:#fff;
        }
        nav a.logout{color:#ff3d00;font-weight:800;}
        .menu-toggle{display:none;font-size:28px;cursor:pointer;color:#000;}
        @media(max-width:900px){
            .menu-toggle{display:block;}
            nav{
                position:absolute;
                top:100%;
                right:20px;
                flex-direction:column;
                width:260px;
                display:none;
                border-radius:24px;
                box-shadow:0 15px 40px rgba(0,0,0,.2);
            }
            nav.show{display:flex;}
            nav a{text-align:center;}
        }

        /* Hero section สำหรับหน้า lesson */
        .lesson-hero{
            background:linear-gradient(to right,#e5e8ab,#f1faee);
            padding:100px 40px;
            text-align:center;
        }
        .lesson-hero h1{
            font-size:42px;
            font-weight:900;
            color:#1d3557;
            margin-bottom:20px;
        }
        .lesson-hero p{
            font-size:20px;
            max-width:800px;
            margin:auto;
            color:#333;
        }

        /* Lessons grid */
        .lessons-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:40px;
            padding:100px 40px;
            max-width:1400px;
            margin:auto;
        }
        .lesson-card{
            background:#fff;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 35px rgba(0,0,0,.1);
            transition:.4s;
            display:flex;
            flex-direction:column;
        }
        .lesson-card:hover{
            transform:translateY(-15px);
            box-shadow:0 25px 60px rgba(0,0,0,.18);
        }
        .lesson-card img{
            width:100%;
            height:200px;
            object-fit:cover;
        }
        .lesson-card-content{
            padding:30px;
            flex:1;
            display:flex;
            flex-direction:column;
        }
        .lesson-card h3{
            font-size:24px;
            margin-bottom:15px;
            color:#1d3557;
        }
        .lesson-card p{
            flex:1;
            margin-bottom:20px;
            color:#555;
        }
        .lesson-card a.button{
            display:block;
            padding:16px;
            background:#ff6a00;
            color:#fff;
            text-align:center;
            border-radius:12px;
            font-weight:700;
            font-size:18px;
            transition:.3s;
            margin-top:auto;
        }
        .lesson-card a.button:hover{
            background:#e63946;
            transform:translateY(-3px);
        }

        /* Footer เดียวกับ home */
        .modern-footer{
            background:#ffffff;
            padding:100px 40px 40px;
            border-top:1px solid rgba(0,0,0,.08);
            margin-top:auto;
        }
        /* (ส่วน footer อื่นๆ คัดลอกจาก home.php เดิม) */
        .footer-container{
            max-width:1200px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:50px;
        }
        .footer-section h3{font-size:22px;margin-bottom:20px;}
        .footer-links a{display:block;margin-bottom:15px;font-weight:500;}
        .footer-links a:hover{color:#ff6a00;padding-left:8px;}
        .social-icons a{width:48px;height:48px;background:#f0f0f0;margin-right:12px;}
        .social-icons img{width:24px;height:24px;}
        .newsletter-form input{padding:16px 20px;border-radius:999px;font-size:16px;}
        .newsletter-form button{padding:16px 32px;font-size:16px;background:#000;color:#fff;border:none;border-radius:999px;cursor:pointer;transition:.3s;}
        .newsletter-form button:hover{background:#ff6a00;}
        .footer-bottom{text-align:center;margin-top:60px;padding-top:30px;border-top:1px solid rgba(0,0,0,.08);font-size:15px;color:#777;}
    </style>
</head>
<body>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({duration:1000,easing:'ease-out-quart',once:true});
        function toggleMenu(){document.getElementById("mainNav").classList.toggle("show");}
    </script>

    <header data-aos="fade-down">
        <a href="home.php" class="logo-link">
            <div class="logo-badge">V</div>
            บทเรียนออนไลน์
        </a>

        <div class="menu-toggle" onclick="toggleMenu()">☰</div>

        <nav id="mainNav">
            <a href="pre-test.php" class="<?= $currentPage=='pre-test.php'?'active':'' ?>">ก่อนเรียน</a>
            <a href="lesson.php" class="<?= $currentPage=='lesson.php'?'active':'' ?>">บทเรียน</a>
            <a href="post-test.php" class="<?= $currentPage=='post-test.php'?'active':'' ?>">หลังเรียน</a>
            <a href="profile.php" class="<?= $currentPage=='profile.php'?'active':'' ?>">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="lesson-hero" data-aos="fade-up">
        <h1>บทเรียนทั้งหมด</h1>
        <p>เลือกบทเรียนที่คุณสนใจเพื่อเริ่มพัฒนาทักษะดิจิทัลและการจัดการสินทรัพย์</p>
    </section>

    <section class="lessons-grid">
        <?php if (!empty($lessons)): ?>
            <?php foreach ($lessons as $index => $lesson): ?>
                <div class="lesson-card" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 200; ?>">
                    <!-- ถ้ามี field image ใน DB ใช้ src="<?= htmlspecialchars($lesson['image']); ?>" -->
                    <img src="m<?= $lesson['id']; ?>.png" alt="<?= htmlspecialchars($lesson['title']); ?>">

                    <div class="lesson-card-content">
                        <h3><?= htmlspecialchars($lesson['title']); ?></h3>
                        <p><?= htmlspecialchars(mb_substr($lesson['description'], 0, 150, 'UTF-8')) . (mb_strlen($lesson['description']) > 150 ? '...' : ''); ?></p>

                        <a href="lesson_detail.php?id=<?= $lesson['id']; ?>" class="button">เข้าสู่บทเรียน →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column:1/-1;text-align:center;font-size:24px;color:#666;">ไม่พบบทเรียนในขณะนี้</p>
        <?php endif; ?>
    </section>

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