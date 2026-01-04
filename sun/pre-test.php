<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include('config.php');

$currentPage = basename($_SERVER['PHP_SELF']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;

    $answers = [
        'q1' => 'b',
        'q2' => 'a',
        'q3' => 'a',
        'q4' => 'a',
        'q5' => 'b',
        'q6' => 'c',
        'q7' => 'd',
        'q8' => 'b',
        'q9' => 'a',
        'q10' => 'd',
        'q11' => 'd',
        'q12' => 'd',
        'q13' => 'd',
        'q14' => 'd',
        'q15' => 'd',
        'q16' => 'd',
        'q17' => 'd',
        'q18' => 'd',
        'q19' => 'd',
        'q20' => 'd',
        'q21' => 'd',
        'q22' => 'd',
        'q23' => 'd',
        'q24' => 'd',
        'q25' => 'd',
    ];

    foreach ($answers as $key => $value) {
        if (isset($_POST[$key]) && $_POST[$key] == $value) {
            $score++;
        }
    }

    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $lesson_id = 1;
        $pre_test_score = $score;

        $check_sql = "SELECT * FROM scores WHERE user_id = $user_id AND lesson_id = $lesson_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $update_sql = "UPDATE scores SET pre_test_score = $pre_test_score WHERE user_id = $user_id AND lesson_id = $lesson_id";
            $conn->query($update_sql);
        } else {
            $insert_sql = "INSERT INTO scores (user_id, lesson_id, pre_test_score) VALUES ($user_id, $lesson_id, $pre_test_score)";
            $conn->query($insert_sql);
        }
    }
    $conn->close();
    ?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลคะแนนแบบทดสอบก่อนเรียน</title>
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
        .result-section{padding:120px 40px;text-align:center;background:linear-gradient(to bottom,#e5e8ab,#f1faee);}
        .result-card{background:#fff;padding:60px;border-radius:30px;box-shadow:0 20px 50px rgba(0,0,0,.15);max-width:600px;margin:auto;}
        .score-circle{width:200px;height:200px;border-radius:50%;background:conic-gradient(#ff6a00 <?= ($score/10)*360 ?>deg, #f0f0f0 0deg);display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 40px;box-shadow:0 15px 40px rgba(255,106,0,.2);}
        .score-circle span{font-size:60px;font-weight:900;color:#1d3557;}
        .score-circle small{font-size:24px;color:#666;}
        .result-card p{font-size:20px;color:#444;margin-bottom:40px;}
        .result-card a.button{padding:18px 50px;background:#ff6a00;color:#fff;font-size:18px;font-weight:700;border-radius:999px;transition:.3s;box-shadow:0 8px 20px rgba(255,106,0,.3);}
        .result-card a.button:hover{background:#e63946;transform:translateY(-5px);}
        .modern-footer{background:#ffffff;padding:100px 40px 40px;border-top:1px solid rgba(0,0,0,.08);margin-top:auto;}
        .footer-container{max-width:1200px;margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:50px;}
        .footer-section h3{font-size:22px;margin-bottom:20px;}
        .footer-links a{display:block;margin-bottom:15px;font-weight:500;}
        .footer-links a:hover{color:#ff6a00;padding-left:8px;}
        .social-icons a{width:48px;height:48px;background:#f0f0f0;margin-right:12px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;}
        .social-icons img{width:24px;height:24px;}
        .newsletter-form input{padding:16px 20px;border-radius:999px;font-size:16px;flex:1;border:1px solid #ddd;}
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
        <a href="home.php" class="logo-link"><div class="logo-badge">V</div>บทเรียนออนไลน์</a>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <nav id="mainNav">
            <a href="pre-test.php" class="active">ก่อนเรียน</a>
            <a href="lesson.php">บทเรียน</a>
            <a href="post-test.php">หลังเรียน</a>
            <a href="profile.php">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="result-section" data-aos="fade-up">
        <div class="result-card">
            <h2>ผลคะแนนแบบทดสอบก่อนเรียน</h2>
            <div class="score-circle">
                <span><?= $score ?></span>
                <small>/ 10</small>
            </div>
            <p>ระบบได้บันทึกคะแนนของคุณเรียบร้อยแล้ว<br>เตรียมพร้อมเข้าสู่บทเรียนต่อไปได้เลย!</p>
            <a href="home.php" class="button">กลับสู่หน้าแรก</a>
            <a href="lesson.php" class="button" style="background:#666;margin-left:20px;">ไปยังบทเรียน</a>
        </div>
    </section>

   
</body>
</html>
<?php
} else {
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบทดสอบก่อนเรียน - บทเรียนออนไลน์</title>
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

        .quiz-hero{background:linear-gradient(to right,rgb(229,232,171),#f1faee);padding:100px 40px;text-align:center;}
        .quiz-hero h1{font-size:42px;font-weight:900;margin-bottom:20px;color:#1d3557;}
        .quiz-hero p{font-size:20px;max-width:800px;margin:auto;color:#333;}

        .quiz-container{max-width:900px;margin:auto;padding:60px 40px;flex:1;}
        .quiz-card{background:#fff;border-radius:30px;padding:60px;box-shadow:0 15px 40px rgba(0,0,0,.12);}
        .progress-bar{width:100%;height:12px;background:#f0f0f0;border-radius:999px;margin-bottom:60px;overflow:hidden;}
        .progress-fill{height:100%;background:#ff6a00;width:10%;transition:width .6s ease;border-radius:999px;}

        .question{display:none;padding:40px 0;}
        .question.active{display:block;animation:fadeIn .8s ease;}
        @keyframes fadeIn{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}

        .question p{font-size:24px;font-weight:600;margin-bottom:40px;color:#1d3557;line-height:1.6;}

        .options label{display:block;margin:25px 0;padding:25px;background:#f8f9fa;border-radius:20px;cursor:pointer;transition:.3s;box-shadow:0 6px 20px rgba(0,0,0,.05);position:relative;}
        .options label:hover{background:#ff6a0018;}
        .options input[type="radio"]{position:absolute;opacity:0;}
        .options input[type="radio"]:checked + span::before{content:"✓";position:absolute;left:25px;top:50%;transform:translateY(-50%);width:30px;height:30px;background:#ff6a00;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;}
        .options span{display:block;padding-left:70px;position:relative;}

        .quiz-nav{display:flex;justify-content:space-between;margin-top:60px;}
        .quiz-nav button{padding:18px 50px;background:#ff6a00;color:#fff;border:none;border-radius:999px;font-size:18px;font-weight:700;cursor:pointer;transition:.3s;box-shadow:0 8px 20px rgba(255,106,0,.3);}
        .quiz-nav button:hover{background:#e63946;transform:translateY(-5px);}
        .quiz-nav button:disabled{background:#ccc;cursor:not-allowed;transform:none;box-shadow:none;}

        .modern-footer{background:#ffffff;padding:100px 40px 40px;border-top:1px solid rgba(0,0,0,.08);}
    </style>
</head>
<body>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({duration:1000,easing:'ease-out-quart',once:true});
        function toggleMenu(){document.getElementById("mainNav").classList.toggle("show");}

        let currentQuestion = 1;
        const totalQuestions = 10;

        function updateProgress() {
            const percent = (currentQuestion / totalQuestions) * 100;
            document.querySelector('.progress-fill').style.width = percent + '%';
        }

        function showQuestion(n) {
            document.querySelectorAll('.question').forEach(q => q.classList.remove('active'));
            document.getElementById('q' + n).classList.add('active');
            currentQuestion = n;
            updateProgress();

            document.getElementById('prevBtn').disabled = (n === 1);
            document.getElementById('nextBtn').style.display = (n === totalQuestions) ? 'none' : 'block';
            document.getElementById('submitBtn').style.display = (n === totalQuestions) ? 'block' : 'none';
        }

        window.onload = function() {
            showQuestion(1);
        };
    </script>

    <header data-aos="fade-down">
        <a href="home.php" class="logo-link"><div class="logo-badge">V</div>บทเรียนออนไลน์</a>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <nav id="mainNav">
            <a href="pre-test.php" class="active">ก่อนเรียน</a>
            <a href="lesson.php">บทเรียน</a>
            <a href="post-test.php">หลังเรียน</a>
            <a href="profile.php">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="quiz-hero" data-aos="fade-up">
        <h1>แบบทดสอบก่อนเรียน</h1>
        <p>ตอบคำถามทั้งหมด 10 ข้อ เพื่อวัดความรู้พื้นฐานก่อนเริ่มบทเรียน</p>
    </section>

    <div class="quiz-container">
        <div class="quiz-card" data-aos="fade-up" data-aos-delay="200">
            <div class="progress-bar"><div class="progress-fill"></div></div>

            <form method="POST" action="pre-test.php" id="quizForm">
                <?php
                $questions = [
                    "บริษัททำสินค้าเพื่อสุขภาพ ต้องการโปรโมทด้วย Influencer แต่มีตัวเลือก 3 คน ได้แก่
–                   คน A: ผู้ติดตามจำนวนมาก แต่เนื้อหาไม่เกี่ยวกับสุขภาพ
–                   คน B: ผู้ติดตามน้อย แต่กลุ่มเป้าหมายเฉพาะทางด้านฟิตเนส
–                   คน C: ค่ารีวิวถูกมาก แต่ Engagement ต่ำ
                    หากต้องการคุณภาพของผู้ติดตามที่ “ตรงกลุ่มจริง” ควรเลือกใคร" => [
                        "a" => "a",
                        "b" => "b",
                        "c" => "c",
                        "d" => "a+c",
                        "e" => "a+b"
                    ],
                    "องค์กรหนึ่งกำลังเปลี่ยนระบบจัดเก็บทรัพย์สินจากรูปแบบเดิมที่ใช้แฟ้มเอกสารกระดาษ มาเป็นระบบดิจิทัลบนคลาวด์เปรียบเทียบข้อมูล พบว่าแม้ระบบใหม่ช่วยเพิ่มความเร็วในการเข้าถึงข้อมูล แต่พบความเสี่ยงด้าน “การยืนยันความถูกต้องของข้อมูลสินทรัพย์” เนื่องจากมีหลายแผนกกรอกข้อมูลพร้อมกัน หากต้องการลดความเสี่ยงดังกล่าวให้มากที่สุด เทคโนโลยีใด “เหมาะสมที่สุด” สำหรับควบคุมความถูกต้องของข้อมูลโดยไม่ต้องอาศัยตัวกลาง" => [
                        "a" => "ระบบฐานข้อมูลแบบรวมศูนย์ (Centralized Database)",
                        "b" => "การใช้เวอร์ชันข้อมูลบนคลาวด์ร่วมกันหลายผู้ใช้",
                        "c" => "โปรแกรมบัญชีออนไลน์ที่มีระบบล็อกอินหลายระดับ",
                        "d" => "การกำหนดสิทธิเข้าถึงเอกสารแบบอ่านอย่างเดียว (Read-Only)",
                        "e" => "บล็อกเชนที่บันทึกข้อมูลเป็นลำดับบล็อกที่ตรวจสอบย้อนหลังได้"
                    ],
                    "บุคคลหนึ่งต้องการใช้เทคโนโลยีดิจิทัลเพื่อตรวจสอบสินทรัพย์ของตนเองทั้งหมด โดยเฉพาะทรัพยากรที่จับต้องไม่ได้ เช่น ความรู้ ทักษะ ข้อมูลส่วนตัว หากต้องการ “เพิ่มศักยภาพในการสร้างมูลค่าในอนาคต” มากกว่าการ “จัดเก็บอย่างเป็นระบบ” ควรเลือกใช้เครื่องมือประเภทใด" => [
                        "a" => "โปรแกรมจัดเก็บข้อมูลดิจิทัลแบบโฟลเดอร์",
                        "b" => "ระบบบันทึกบัญชีรายรับรายจ่าย",
                        "c" => "แพลตฟอร์มเรียนรู้ออนไลน์ที่บันทึกความก้าวหน้าทักษะ",
                        "d" => "โฟลเดอร์เก็บไฟล์เอกสารการเรียน",
                        "e" => "แอปบันทึกประวัติพฤติกรรมการซื้อสินค้า"
                    ],
                    "นักเรียนต้องจำแนก “สินทรัพย์ที่จับต้องไม่ได้” จากฐานข้อมูลชุมชน โดยฐานข้อมูลนี้มีทั้งไฟล์เอกสาร ภาพถ่าย รายชื่อสมาชิกท้องถิ่น และแบบสอบถามที่ระบุถึง “ความรู้ที่ถ่ายทอดในกิจกรรมชุมชน” ซึ่งไม่ได้ถูกจัดเก็บเป็นไฟล์ใด ๆ แต่มีคุณค่าเมื่อถ่ายทอดจากคนสู่คน ตามหลักสินทรัพย์ดิจิทัลและสินทรัพย์ไม่มีตัวตน 
ข้อใดนับเป็น “สินทรัพย์ที่จับต้องไม่ได้ แต่ไม่ปรากฏในรูปไฟล์ดิจิทัล” ที่มีคุณค่าจริง
" => [
                        "a" => "ไฟล์รูปภาพกิจกรรม",
                        "b" => "คู่มือการประชุมที่อยู่ในรูป PDF",
                        "c" => "Spreadsheet รายชื่อสินทรัพย์",
                        "d" => "แบบสอบถามที่ถูกสแกนเป็นไฟล์ภาพ",
                        "e" => "ความรู้เชิงปฏิบัติจากผู้เชี่ยวชาญในพื้นที่"
                    ],
                    "องค์กรหนึ่งมีสินทรัพย์ประกอบด้วยเงินสด ที่ดิน เครื่องจักร และ “ฐานข้อมูลลูกค้า” ซึ่งประเมินได้ว่าเป็นสินทรัพย์ที่สร้างรายได้สูงสุดในระยะยาว หากองค์กรต้องการเพิ่ม “ความสามารถในการสร้างมูลค่า” ของฐานข้อมูลลูกค้าโดยตรง แต่ไม่ต้องการเพิ่มค่าใช้จ่ายด้านซอฟต์แวร์ใหม่ การใช้เทคโนโลยีแบบใดต่อไปนี้ “เพิ่มคุณค่า” ได้มากที่สุด" => [
                        "a" => "เก็บข้อมูลเป็นคลาวด์เพื่อความปลอดภัย",
                        "b" => "ใช้ AI วิเคราะห์พฤติกรรมลูกค้าเพื่อเพิ่มโอกาสทางรายได้",
                        "c" => "สำรองข้อมูลไว้ในเซิร์ฟเวอร์แยก",
                        "d" => "จัดเรียงข้อมูลใหม่ใน Excel ให้ค้นหาเร็วขึ้น",
                        "e" => "เพิ่มสิทธิ์เข้าถึงข้อมูลให้ทุกฝ่ายใช้งานอิสระ"
                    ],
                    "ในระบบ IoT ติดตามสินทรัพย์ของโรงงาน พบว่าข้อมูลตำแหน่งมีความถี่สูงมากจนการวิเคราะห์โหลดหนัก แม้จะพยายามลดความถี่แล้ว แต่ปัญหาคือ “ข้อมูลที่ลดความถี่อาจทำให้สูญเสียเหตุการณ์สำคัญ” โรงงานต้องการให้ระบบส่งข้อมูลแบบ “คัดกรองเหตุการณ์สำคัญ” และละเว้นเหตุการณ์ปกติทั้งหมด ต้องใช้เทคโนโลยีหรือแนวคิดใด" => [
                        "a" => "ใช้อัลกอริทึม Event-Based Tracking",
                        "b" => "ส่งข้อมูลตามเวลาที่กำหนดเท่านั้น",
                        "c" => "ใช้ฐานข้อมูลรวมศูนย์",
                        "d" => "เปลี่ยนเป็นการบันทึกข้อมูลแบบ Batch",
                        "e" => "ปิดเซ็นเซอร์บางส่วนเพื่อประหยัดพลังงาน"
                    ],
                    "องค์กรใช้ระบบจัดเก็บสินทรัพย์แบบรวมศูนย์ ทำให้เกิดปัญหา “หากเซิร์ฟเวอร์ล่มจะไม่สามารถเข้าถึงข้อมูลได้” และ “มีโอกาสที่ผู้ดูแลเพียงคนเดียวจะปรับข้อมูลโดยไม่ถูกตรวจสอบ” หากต้องการทั้ง 1.ลดความเสี่ยงศูนย์กลางเดียว2.เพิ่มความโปร่งใสของการบันทึก 3.แต่ยังต้องควบคุมสิทธิ์การเขียนข้อมูลไม่ให้ทุกคนทำได้ควรเลือกแนวทางใด" => [
                        "a" => "ย้ายข้อมูลไปเซิร์ฟเวอร์สำรองอีกแห่งหนึ่ง",
                        "b" => "ใช้ Blockchain แบบ Permissioned ที่มีสิทธิ์ควบคุมผู้บันทึก",
                        "c" => "ใช้ Spreadsheet บนคลาวด์ให้ทุกคนแก้ได้",
                        "d" => "ให้ผู้ดูแลเพียงคนเดียวตรวจสอบข้อมูลทั้งหมด",
                        "e" => "เก็บข้อมูลไว้ในอุปกรณ์ออฟไลน์"
                    ],
                    "องค์กรต้องการตรวจสอบ “การเปลี่ยนแปลงมูลค่าสินทรัพย์แบบเรียลไทม์” ข้อมูลต้องกันปลอมแปลงสูง ควรใช้เทคโนโลยีใดเหมาะสุด" => [
                        "a" => "API Sync",
                        "b" => "Spreadsheet",
                        "c" => "Database ทั่วไป",
                        "d" => "Cloud Storage",
                        "e" => "Blockchain Ledger"
                    ],
                    "สินทรัพย์ดิจิทัลประเภทใด “มูลค่าเปลี่ยนได้ตามการใช้งานของผู้ใช้” มากที่สุด" => [
                        "a" => "ลิขสิทธิ์",
                        "b" => "ที่ดิน",
                        "c" => "เครื่องจักร",
                        "d" => "เงินสด",
                        "e" => "อาคาร"
                    ],
                    "ข้อมูลมูลค่าสินทรัพย์ถูกต้อง แต่การตัดสินใจผิดพลาด เกิดจากความล้มเหลวของส่วนใด" => [
                       "a" => "การเก็บข้อมูล",
                        "b" => "ระบบคลาวด์",
                        "c" => "การตีความข้อมูล",
                        "d" => "ประเภทสินทรัพย์",
                        "e" => "การสำรองข้อมูล"
                    ],
                    "ฝ่ายบัญชีเลือกใช้ระบบคลาวด์เพื่อจัดการข้อมูลสินทรัพย์ เพราะต้องการให้พนักงานทุกฝ่ายเข้าถึงข้อมูลร่วมกันได้ สาเหตุใดเป็น “ความเสี่ยงใหม่” ที่อาจเกิดขึ้น" => [
                       "a" => "สิทธิ์เข้าถึงอาจเปิดกว้างเกินความจำเป็น",
                        "b" => "ข้อมูลสูญหายจากเครื่องพนักงาน",
                        "c" => "มูลค่าสินทรัพย์ลดลง",
                        "d" => "การบันทึกข้อมูลช้ากว่าเดิม",
                        "e" => "ไม่สามารถแชร์ไฟล์ได้"
                    ],
                    "องค์กรหนึ่งใช้ “ระบบบัญชีออนไลน์” เพื่ออัปเดตข้อมูลรายรับ–รายจ่ายแบบเรียลไทม์ แต่ฝ่ายบริหารกลับพบว่าผลวิเคราะห์สภาพคล่องไม่สอดคล้อง แนวคิดใดอธิบายปัญหาได้ดีที่สุด" => [
                       "a" => "ระบบออนไลน์ทำงานช้ากว่าปกติ",
                        "b" => "มีข้อมูลบางส่วนยังไม่ผ่านการตรวจสอบก่อนบันทึก",
                        "c" => "การเข้ารหัสข้อมูลผิดพลาด",
                        "d" => "รายงานถูกสร้างเกินความจำเป็น",
                        "e" => "สินทรัพย์มีมูลค่าเพิ่มขึ้นภายในวันเดียว"
                    ],
                    "ผู้เรียนเลือกใช้แอปบริหารการเงินที่สามารถเชื่อมบัญชีธนาคารอัตโนมัติและจัดหมวดหมู่ค่าใช้จ่าย แต่ข้อมูลบางรายการไม่ถูกจัดประเภท จุดอ่อนของระบบน่าจะเกี่ยวข้องกับอะไร" => [
                       "a" => "แอปไม่มีระบบคลาวด์",
                        "b" => "ผู้ใช้ลืมอัปเดตข้อมูลรายวัน",
                        "c" => "ความปลอดภัยต่ำ",
                        "d" => "แอปไม่สามารถสร้างกราฟได้",
                        "e" => "การดึงข้อมูลถูกจำกัดโดยเงื่อนไขของธนาคาร"
                    ],
                    "เมื่อวิเคราะห์แนวโน้มรายจ่ายด้วยโปรแกรมตารางคำนวณ ผู้เรียนพบว่ากราฟที่ได้ “ตีความผิด” จากค่าใช้จ่ายจริง ทั้งที่สูตรคำนวณถูกต้อง ปัญหามาจากอะไรได้มากที่สุด" => [
                       "a" => "ชนิดกราฟไม่เหมาะกับประเภทของข้อมูล",
                        "b" => "โปรแกรมคำนวณช้ากว่าปกติ",
                        "c" => "ไฟล์ถูกบันทึกแบบอ่านอย่างเดียว",
                        "d" => "ข้อมูลอยู่ในคลาวด์",
                        "e" => "ไม่มีการใช้รหัสผ่านป้องกันไฟล์"
                    ],
                    "ผู้ใช้ต้องการวิเคราะห์ต้นทุนรวมของสินทรัพย์โดยดึงข้อมูลจากหลายแหล่ง เช่น Spreadsheet, แอปบัญชีออนไลน์, และฐานข้อมูล IoT ฟีเจอร์ใดของเครื่องมือดิจิทัลตอบโจทย์ที่สุด" => [
                       "a" => "การแปลงข้อมูลเป็นภาพ",
                        "b" => "การเชื่อมข้อมูลอัตโนมัติ",
                        "c" => "การตั้งชื่อไฟล์ให้สอดคล้องกัน",
                        "d" => "การเก็บข้อมูลไว้เครื่องเดียว",
                        "e" => "การเข้ารหัสข้อมูลร่วมกัน"
                    ]
                ];

                $qNumber = 1;
                foreach ($questions as $question => $choices) {
                    echo "<div class='question' id='q$qNumber'>";
                    echo "<p>$qNumber. $question</p>";
                    echo "<div class='options'>";
                    foreach ($choices as $key => $choice) {
                        echo "<label><input type='radio' name='q$qNumber' value='$key' required><span>$choice</span></label>";
                    }
                    echo "</div>";
                    echo "</div>";
                    $qNumber++;
                }
                ?>

                <div class="quiz-nav">
                    <button type="button" id="prevBtn" onclick="showQuestion(currentQuestion - 1)">ย้อนกลับ</button>
                    <button type="button" id="nextBtn" onclick="showQuestion(currentQuestion + 1)">ถัดไป</button>
                    <button type="submit" id="submitBtn">ส่งคำตอบ</button>
                </div>
            </form>
        </div>
    </div>

    
</body>
</html>
<?php } ?>