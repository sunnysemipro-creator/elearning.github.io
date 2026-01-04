<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include('config.php');

$currentPage = basename($_SERVER['PHP_SELF']);

// ดึงข้อมูล ID ของบทเรียนจาก URL
$lesson_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($lesson_id == 0) {
    header("Location: lesson.php");
    exit;
}

// ดึงข้อมูลบทเรียน
$sql = "SELECT * FROM lessons WHERE id = $lesson_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $lesson = $result->fetch_assoc();
} else {
    header("Location: lesson.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($lesson['title']); ?> - บทเรียนออนไลน์">
    <title><?= htmlspecialchars($lesson['title']); ?> - บทเรียนออนไลน์</title>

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

        /* Header เดียวกับ home/lesson */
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

        /* Hero สำหรับ detail */
        .detail-hero{
            background:linear-gradient(to bottom,rgb(229,232,171),#f1faee);
            padding:120px 40px 80px;
            text-align:center;
        }
        .detail-hero h1{
            font-size:42px;
            font-weight:900;
            color:#1d3557;
            margin-bottom:20px;
        }
        .detail-hero p{
            font-size:20px;
            max-width:900px;
            margin:auto;
            color:#333;
        }

        /* Content section */
        .detail-content{
            padding:80px 40px;
            max-width:1100px;
            margin:auto;
        }
        .detail-content h2{
            font-size:32px;
            margin-bottom:30px;
            color:#1d3557;
            text-align:center;
        }
        .detail-text{
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 35px rgba(0,0,0,.1);
            font-size:18px;
            line-height:1.9;
            margin-bottom:40px;
        }
        .video-embed{
            position:relative;
            padding-bottom:56.25%; /* 16:9 */
            height:0;
            overflow:hidden;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,.15);
            margin:60px 0;
        }
        .video-embed iframe{
            position:absolute;
            top:0;left:0;
            width:100%;
            height:100%;
            border:0;
        }
        .actions{
            display:flex;
            gap:20px;
            justify-content:center;
            flex-wrap:wrap;
            margin-top:40px;
        }
        .actions a.button{
            padding:18px 40px;
            background:#ff6a00;
            color:#fff;
            font-size:18px;
            font-weight:700;
            border-radius:12px;
            transition:.3s;
        }
        .actions a.button:hover{
            background:#e63946;
            transform:translateY(-5px);
        }
        .actions a.button.secondary{
            background:#666;
        }
        .actions a.button.secondary:hover{
            background:#444;
        }

        /* Footer */
        .modern-footer{
            background:#ffffff;
            padding:100px 40px 40px;
            border-top:1px solid rgba(0,0,0,.08);
            margin-top:auto;
        }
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

    <section class="detail-hero" data-aos="fade-up">
        <h1><?= htmlspecialchars($lesson['title']); ?></h1>
        <p>เรียนรู้และพัฒนาทักษะดิจิทัลในการจัดการสินทรัพย์อย่างมีประสิทธิภาพ</p>
    </section>

    <section class="detail-content">
        <div class="detail-text" data-aos="fade-up" data-aos-delay="200">
            <?= nl2br(htmlspecialchars($lesson['description'])); ?>
        </div>

        <?php if (!empty($lesson['link'])): ?>
            <?php
            // ตรวจจับว่าเป็น YouTube หรือไม่ เพื่อ embed
            $is_youtube = preg_match('/youtube\.com|youtu\.be/', $lesson['link']);
            ?>
            <?php if ($is_youtube): ?>
                <?php
                // แปลง link เป็น embed
                $video_id = '';
                if (preg_match('/youtube\.com\/watch\?v=([^\&]+)/', $lesson['link'], $match)) {
                    $video_id = $match[1];
                } elseif (preg_match('/youtu\.be\/([^\?]+)/', $lesson['link'], $match)) {
                    $video_id = $match[1];
                }
                ?>
                <?php if ($video_id): ?>
                    <div class="video-embed" data-aos="zoom-in" data-aos-delay="400">
                        <iframe src="https://www.youtube.com/embed/<?= $video_id; ?>?rel=0" allowfullscreen></iframe>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="actions" data-aos="fade-up" data-aos-delay="400">
                    <a href="<?= htmlspecialchars($lesson['link']); ?>" target="_blank" class="button">📘 เข้าสู่เนื้อหาวิชา (ลิงค์ภายนอก)</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p style="text-align:center;color:#666;font-size:20px;" data-aos="fade-up">ไม่มีลิงค์เนื้อหาเพิ่มเติมสำหรับบทเรียนนี้</p>
        <?php endif; ?>

        <div class="actions" data-aos="fade-up" data-aos-delay="600">
            <a href="lesson.php" class="button secondary">← กลับไปยังรายการบทเรียน</a>
            <a href="pre-test.php" class="button">ทำแบบทดสอบก่อนเรียน</a>
            <a href="post-test.php" class="button">ทำแบบทดสอบหลังเรียน</a>
        </div>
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