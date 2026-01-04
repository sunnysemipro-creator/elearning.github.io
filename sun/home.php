<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ระบบบทเรียนออนไลน์ พร้อมแบบทดสอบก่อนและหลังเรียน พัฒนาทักษะดิจิทัลและการเงิน">
    <title>หน้าแรก - บทเรียนออนไลน์</title>

    <!-- Google Font Kanit (ฟอนต์ไทยที่สวย อ่านง่าย ทันสมัย) -->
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
            font-weight:400;
        }
        h1,h2,h3,h4,h5,h6{
            font-weight:700;
            line-height:1.3;
        }

        /* ลิงค์ทั่วไป - ไม่ให้เป็นสีน้ำเงิน underline แบบเก่า */
        a{
            color:#ff6a00; /* สีแบรนด์ส้ม */
            text-decoration:none;
            transition:all .3s ease;
        }
        a:hover{
            color:#e63946; /* ส้มเข้มขึ้นตอน hover */
            text-decoration:underline; /* underline เบาๆ เฉพาะ hover */
        }

        /* Parallax hero */
        .hero{
            background:linear-gradient(to right,rgb(229,232,171),#f1faee);
            background-attachment:fixed;
            display:flex;
            flex-wrap:wrap;
            align-items:center;
            justify-content:center;
            padding:120px 20px;
            gap:50px;
            position:relative;
            overflow:hidden;
        }
        .hero::before{
            content:'';
            position:absolute;
            top:0;left:0;right:0;bottom:0;
            background:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%23ff6a00" opacity="0.2"/><circle cx="80" cy="50" r="3" fill="%23fff" opacity="0.3"/><circle cx="50" cy="70" r="2.5" fill="%23a8dadc" opacity="0.25"/></svg>') repeat;
            animation: float 30s infinite linear;
        }
        @keyframes float{0%{transform:translateY(0);}100%{transform:translateY(-100px);}}

        .hero-text{flex:1 1 500px;max-width:600px;}
        .hero-text h1{font-size:42px;margin-bottom:20px;color:#1d3557;}
        .hero-text p{font-size:20px;color:#333;}
        .hero-image{flex:1 1 300px;max-width:500px;}
        .hero-image img{width:100%;max-width:450px;border-radius:20px;box-shadow:0 15px 40px rgba(0,0,0,.15);}

        /* Header */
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
        nav a.logout{
            color:#ff3d00;
            font-weight:800;
        }

        @media(max-width:900px){
            .menu-toggle{display:block;font-size:28px;cursor:pointer;color:#000;}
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
        }

        /* Cards section */
        .cards-section{
            padding:100px 40px;
            max-width:1400px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:40px;
            background:#f8f9fa;
        }
        .card{
            background:#fff;
            border-radius:20px;
            box-shadow:0 10px 35px rgba(0,0,0,.1);
            padding:40px;
            text-align:center;
            transition:.4s;
        }
        .card:hover{
            transform:translateY(-15px) scale(1.03);
            box-shadow:0 25px 60px rgba(0,0,0,.18);
        }
        .card h3{
            font-size:24px;
            margin-bottom:20px;
            color:#1d3557;
        }
        .card a{
            font-size:20px;
            font-weight:700;
            display:inline-block;
            margin-top:20px;
        }
        .card a::after{
            content:' →';
            margin-left:8px;
            transition:.3s;
        }
        .card a:hover::after{
            margin-left:15px;
        }

        /* Quote section */
        .quote-section{
            padding:120px 40px;
            text-align:center;
            background:linear-gradient(to bottom,#f1faee,#f8f9fa);
        }
        .quote-text{
            font-size:36px;
            font-weight:800;
            max-width:900px;
            margin:auto;
            color:#1d3557;
        }
        .quote-author{
            font-size:20px;
            color:#666;
            margin-top:30px;
            font-weight:500;
        }

        /* Video section - แก้ลิงค์ไม่ให้สีน้ำเงิน + layout สวยขึ้น */
        .video-card{
            padding:100px 40px;
            max-width:1400px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:40px;
            background:#ffffff;
        }
        .video-item{
            background:#fff;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 35px rgba(0,0,0,.1);
            transition:.4s;
            display:flex;
            flex-direction:column;
        }
        .video-item:hover{
            transform:translateY(-12px);
            box-shadow:0 25px 60px rgba(0,0,0,.18);
        }
        .video-item img{
            width:100%;
            height:220px;
            object-fit:cover;
        }
        .video-item a{
            display:block;
            flex:1;
            padding:25px;
            color:#1d3557;
            text-decoration:none;
            font-weight:600;
            font-size:18px;
            text-align:center;
            transition:.3s;
        }
        .video-item a:hover{
            color:#ff6a00;
        }

        /* Banner */
        .banner-section{
            padding:60px 40px;
            max-width:1400px;
            margin:auto;
        }
        .banner-img{
            width:100%;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,.15);
            transition:.5s;
        }
        .banner-img:hover{transform:scale(1.02);}

        /* Footer */
        .modern-footer{
            background:#ffffff;
            padding:100px 40px 40px;
            border-top:1px solid rgba(0,0,0,.08);
            margin-top:80px;
        }
        .footer-container{
            max-width:1200px;
            margin:auto;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:50px;
        }
        .footer-section h3{
            font-size:22px;
            margin-bottom:20px;
        }
        .footer-links a{
            display:block;
            margin-bottom:15px;
            font-weight:500;
        }
        .footer-links a:hover{
            color:#ff6a00;
            padding-left:8px;
        }
        .social-icons a{
            width:48px;
            height:48px;
            background:#f0f0f0;
            margin-right:12px;
        }
        .social-icons img{
            width:24px;
            height:24px;
        }
        .newsletter-form input{
            padding:16px 20px;
            border-radius:999px;
            font-size:16px;
        }
        .newsletter-form button{
            padding:16px 32px;
            font-size:16px;
        }
        .footer-bottom{
            text-align:center;
            margin-top:60px;
            padding-top:30px;
            border-top:1px solid rgba(0,0,0,.08);
            font-size:15px;
            color:#777;
        }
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


        <nav id="mainNav">
            <a href="pre-test.php" class="<?= $currentPage=='pre-test.php'?'active':'' ?>">ก่อนเรียน</a>
            <a href="lesson.php" class="<?= $currentPage=='lesson.php'?'active':'' ?>">บทเรียน</a>
            <a href="post-test.php" class="<?= $currentPage=='post-test.php'?'active':'' ?>">หลังเรียน</a>
            <a href="profile.php" class="<?= $currentPage=='profile.php'?'active':'' ?>">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="hero" data-aos="zoom-in">
        <div class="hero-text" data-aos="fade-right" data-aos-delay="300">
            <h1>สวัสดีคุณ <?= $_SESSION['user_name'] ?? 'ผู้ใช้'; ?> 🎉</h1>
            <p>ยินดีต้อนรับเข้าสู่ระบบบทเรียนออนไลน์ พัฒนาทักษะดิจิทัลและการเงินเพื่ออนาคตที่มั่นคง</p>
        </div>
        <div class="hero-image" data-aos="fade-left" data-aos-delay="500">
            <img src="gi.gif" alt="ภาพต้อนรับการเรียนออนไลน์">
        </div>
    </section>

    <section class="cards-section">
        <div class="card" data-aos="flip-up" data-aos-delay="100">
            <h3>แบบทดสอบก่อนเรียน</h3>
            <a href="pre-test.php">เริ่มทำเลย</a>
        </div>
        <div class="card" data-aos="flip-up" data-aos-delay="400">
            <h3>บทเรียน</h3>
            <a href="lesson.php">เข้าเรียนเลย</a>
        </div>
        <div class="card" data-aos="flip-up" data-aos-delay="700">
            <h3>แบบทดสอบหลังเรียน</h3>
            <a href="post-test.php">ทำแบบทดสอบ</a>
        </div>
    </section>

    <section class="quote-section" data-aos="fade-up">
        <div class="quote-text">
            “การเรียนรู้ตลอดชีวิต คือกุญแจสู่ความสำเร็จในยุคดิจิทัล”
        </div>
        <div class="quote-author">- แรงบันดาลใจสำหรับนักเรียนทุกคน</div>
    </section>

    <section class="video-card">
        <div class="video-item" data-aos="flip-left" data-aos-delay="100">
            <a href="https://www.youtube.com/watch?v=8IEKWiyL8gg" target="_blank" rel="noopener">
                <img src="m1.png" alt="ทำความเข้าใจ ‘สินทรัพย์’">
                <p>ทำความเข้าใจ ‘สินทรัพย์’</p>
            </a>
        </div>
        <div class="video-item" data-aos="flip-left" data-aos-delay="300">
            <a href="https://www.youtube.com/watch?v=cuAOm00VVzA" target="_blank" rel="noopener">
                <img src="m2.png" alt="การใช้เครื่องมือดิจิทัลจัดการข้อมูล">
                <p>การใช้เครื่องมือดิจิทัลในการจัดการข้อมูลสินทรัพย์และการเงิน</p>
            </a>
        </div>
        <div class="video-item" data-aos="flip-left" data-aos-delay="500">
            <a href="https://www.youtube.com/watch?v=ekyD_YJyUoQ" target="_blank" rel="noopener">
                <img src="m3.png" alt="การวางแผนการเงินด้วยเทคโนโลยี">
                <p>การวางแผนการเงินและการออมด้วยเทคโนโลยีดิจิทัล</p>
            </a>
        </div>
        <div class="video-item" data-aos="flip-left" data-aos-delay="700">
            <a href="https://www.youtube.com/watch?v=WmYHR_H_oiA" target="_blank" rel="noopener">
                <img src="m4.png" alt="แนวคิดการเป็นผู้ประกอบการ">
                <p>แนวคิดการเป็นผู้ประกอบการ</p>
            </a>
        </div>
    </section>

    <section class="banner-section" data-aos="zoom-in">
        <img src="b5.png" alt="แบนเนอร์โปรโมตคอร์ส" class="banner-img">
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
                    <a href="#" aria-label="Facebook">
                        <img src="f1.png" alt="Facebook">
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y'); ?> บทเรียนออนไลน์ ภูวฤทธิ์ สงวนลิขสิทธิ์</p>
        </div>
    </footer>

</body>
</html>