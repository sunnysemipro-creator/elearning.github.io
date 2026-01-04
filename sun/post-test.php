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
    ];

    foreach ($answers as $key => $value) {
        if (isset($_POST[$key]) && $_POST[$key] == $value) {
            $score++;
        }
    }

    // บันทึกคะแนน post-test
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $lesson_id = 1;
        $post_test_score = $score;

        $check_sql = "SELECT * FROM scores WHERE user_id = $user_id AND lesson_id = $lesson_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $update_sql = "UPDATE scores SET post_test_score = $post_test_score WHERE user_id = $user_id AND lesson_id = $lesson_id";
            $conn->query($update_sql);
        } else {
            $insert_sql = "INSERT INTO scores (user_id, lesson_id, post_test_score) VALUES ($user_id, $lesson_id, $post_test_score)";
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
    <title>ผลคะแนนแบบทดสอบหลังเรียน</title>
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
        .result-section{padding:120px 40px;text-align:center;background:linear-gradient(to bottom,#e8f5e9,#ffffff);flex:1;}
        .result-card{background:#fff;padding:60px;border-radius:30px;box-shadow:0 20px 50px rgba(0,0,0,.15);max-width:600px;margin:auto;}
        .score-circle{width:200px;height:200px;border-radius:50%;background:conic-gradient(#66bb6a <?= ($score/10)*360 ?>deg, #f0f0f0 0deg);display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 40px;box-shadow:0 15px 40px rgba(102,187,106,.3);}
        .score-circle span{font-size:60px;font-weight:900;color:#1d3557;}
        .score-circle small{font-size:24px;color:#666;}
        .result-card p{font-size:20px;color:#444;margin-bottom:40px;}
        .result-card a.button{padding:18px 50px;background:#66bb6a;color:#fff;font-size:18px;font-weight:700;border-radius:999px;transition:.3s;box-shadow:0 8px 20px rgba(102,187,106,.3);}
        .result-card a.button:hover{background:#4caf50;transform:translateY(-5px);}
        .result-card a.button.secondary{background:#666;margin-left:20px;}
        .result-card a.button.secondary:hover{background:#444;}
        .modern-footer{background:#ffffff;padding:80px 40px 40px;border-top:1px solid rgba(0,0,0,.08);}
        .footer-container{max-width:1200px;margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:50px;}
        .footer-section h3{font-size:22px;margin-bottom:20px;}
        .footer-links a{display:block;margin-bottom:15px;font-weight:500;}
        .footer-links a:hover{color:#ff6a00;padding-left:8px;}
        .social-icons a{width:48px;height:48px;background:#f0f0f0;margin-right:12px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;}
        .social-icons img{width:24px;height:24px;}
        .newsletter-form{display:flex;gap:10px;}
        .newsletter-form input{flex:1;padding:16px 20px;border-radius:999px;font-size:16px;border:1px solid #ddd;}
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
            <a href="pre-test.php">ก่อนเรียน</a>
            <a href="lesson.php">บทเรียน</a>
            <a href="post-test.php" class="active">หลังเรียน</a>
            <a href="profile.php">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="result-section" data-aos="fade-up">
        <div class="result-card">
            <h2>ผลคะแนนแบบทดสอบหลังเรียน</h2>
            <div class="score-circle">
                <span><?= $score ?></span>
                <small>/ 10</small>
            </div>
            <p>ระบบได้บันทึกคะแนนของคุณเรียบร้อยแล้ว<br>ยินดีด้วยกับความก้าวหน้าในการเรียนรู้!</p>
            <a href="home.php" class="button">กลับสู่หน้าแรก</a>
            <a href="profile.php" class="button secondary">ดูโปรไฟล์</a>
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
<?php
} else {
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบทดสอบหลังเรียน - บทเรียนออนไลน์</title>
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
        .options input[type="radio"]:checked + span::before{content:"✓";position:absolute;left:25px;top:50%;transform:translateY(-50%);width:30px;height:30px;background:#ff6a00;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:20px;}
        .options span{display:block;padding-left:70px;position:relative;font-size:18px;}

        .quiz-nav{display:flex;justify-content:space-between;margin-top:60px;}
        .quiz-nav button{padding:18px 50px;background:#ff6a00;color:#fff;border:none;border-radius:999px;font-size:18px;font-weight:700;cursor:pointer;transition:.3s;box-shadow:0 8px 20px rgba(255,106,0,.3);}
        .quiz-nav button:hover{background:#e63946;transform:translateY(-5px);}
        .quiz-nav button:disabled{background:#ccc;cursor:not-allowed;transform:none;box-shadow:none;}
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
            <a href="pre-test.php">ก่อนเรียน</a>
            <a href="lesson.php">บทเรียน</a>
            <a href="post-test.php" class="active">หลังเรียน</a>
            <a href="profile.php">โปรไฟล์</a>
            <a href="logout.php" class="logout">ออกจากระบบ</a>
        </nav>
    </header>

    <section class="quiz-hero" data-aos="fade-up">
        <h1>แบบทดสอบหลังเรียน</h1>
        <p>ตอบคำถามทั้งหมด 10 ข้อ เพื่อวัดความรู้หลังจากเรียนจบบทเรียน</p>
    </section>

    <div class="quiz-container">
        <div class="quiz-card" data-aos="fade-up" data-aos-delay="200">
            <div class="progress-bar"><div class="progress-fill"></div></div>

            <form method="POST" action="post-test.php" id="quizForm">
                <?php
                $questions = [
                    "AI ในห้องเรียนสามารถช่วยเพิ่มประสิทธิภาพในการเรียนการสอนได้อย่างไร?" => [
                        "a" => "ช่วยให้ครูสอนแบบเดียวกันกับทุกคน",
                        "b" => "ปรับการเรียนการสอนให้เหมาะสมกับนักเรียนแต่ละคน",
                        "c" => "ทำให้นักเรียนเรียนไม่จบ",
                        "d" => "ทำให้ครูไม่ต้องสอนอีกต่อไป"
                    ],
                    "การใช้ AI ในการจัดการห้องเรียนสามารถช่วยครูได้ในด้านใด?" => [
                        "a" => "ช่วยครูประเมินผลการเรียนของนักเรียนแบบอัตโนมัติ",
                        "b" => "ทำให้ครูไม่ต้องสอน",
                        "c" => "ช่วยครูทำแบบฝึกหัดเอง",
                        "d" => "ทำให้ห้องเรียนไม่มีการเรียนการสอน"
                    ],
                    "ข้อเสียของการใช้ AI ในการเรียนการสอนคืออะไร?" => [
                        "a" => "การปฏิสัมพันธ์ระหว่างครูและนักเรียนอาจลดลง",
                        "b" => "นักเรียนจะเข้าใจบทเรียนเร็วขึ้น",
                        "c" => "นักเรียนสามารถเรียนรู้ทุกอย่างได้ทันที",
                        "d" => "AI จะช่วยให้ห้องเรียนมีความเป็นระเบียบมากขึ้น"
                    ],
                    "เทคโนโลยี AI ที่ใช้ในการเรียนการสอนตัวอย่างใด?" => [
                        "a" => "การใช้หุ่นยนต์หรือโปรแกรมจำลองเพื่อช่วยในการเรียนรู้",
                        "b" => "การใช้หนังสือเรียนแบบดั้งเดิม",
                        "c" => "การใช้ปากกาและกระดาษในการทำการบ้าน",
                        "d" => "การใช้สื่อการเรียนการสอนแบบพิมพ์"
                    ],
                    "AI ในห้องเรียนสามารถช่วยครูในการประเมินผลได้อย่างไร?" => [
                        "a" => "โดยการทำแบบทดสอบให้เสร็จภายใน 5 นาที",
                        "b" => "โดยการติดตามผลการเรียนและสร้างรายงานผลแบบอัตโนมัติ",
                        "c" => "โดยการให้ครูสอนซ้ำๆ",
                        "d" => "โดยการทำให้การประเมินผลเป็นเรื่องที่ไม่จำเป็น"
                    ],
                    "ข้อใดเป็นความท้าทายของการใช้ AI ในการศึกษา?" => [
                        "a" => "AI สามารถเข้าใจอารมณ์นักเรียนได้ดี",
                        "b" => "AI สามารถสอนแทนครูได้ทุกวิชา",
                        "c" => "ความเป็นส่วนตัวและข้อมูลของนักเรียน",
                        "d" => "AI สามารถสร้างข้อสอบได้แม่นยำ"
                    ],
                    "AI สามารถปรับบทเรียนตามความสามารถของนักเรียนได้อย่างไร?" => [
                        "a" => "โดยใช้หนังสือเรียนที่มีหลายบท",
                        "b" => "โดยครูใช้วิธีการสอนเดิมๆ",
                        "c" => "โดยทำแบบฝึกหัดอย่างเดียว",
                        "d" => "โดยวิเคราะห์ข้อมูลนักเรียนและปรับเนื้อหาให้เหมาะสม"
                    ],
                    "ระบบ AI ที่ใช้ช่วยการเรียนการสอนมักมีรูปแบบใด?" => [
                        "a" => "การจัดกิจกรรมกลางแจ้ง",
                        "b" => "แอปพลิเคชันเพื่อการเรียนรู้แบบโต้ตอบ",
                        "c" => "สมุดงานและเอกสารกระดาษ",
                        "d" => "บัตรคำและเกมกระดาน"
                    ],
                    "เหตุใดการนำ AI มาใช้ในการศึกษาจึงต้องใช้ความระมัดระวัง?" => [
                        "a" => "อาจมีปัญหาเกี่ยวกับจริยธรรมและข้อมูลส่วนบุคคล",
                        "b" => "AI ไม่สามารถคิดเลขได้",
                        "c" => "เพราะนักเรียนจะเก่งเกินไป",
                        "d" => "เพราะครูจะไม่เข้าใจ AI"
                    ],
                    "ข้อใดคือตัวอย่างของการนำ AI มาใช้จริงในการศึกษา?" => [
                        "a" => "ให้ครูเขียนกระดานทุกวัน",
                        "b" => "ให้นักเรียนใช้สมุดบันทึกเท่านั้น",
                        "c" => "ห้ามใช้อุปกรณ์อิเล็กทรอนิกส์",
                        "d" => "ใช้ระบบแนะนำบทเรียนอัตโนมัติตามผลการเรียน"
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
    <!-- ไม่มี footer ในหน้าทำ quiz -->
</body>
</html>
<?php } ?>