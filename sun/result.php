<?php
// รับคะแนนจาก URL
$score = isset($_GET['score']) ? $_GET['score'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการทดสอบ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .result-container {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            width: 400px;
        }

        h2 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .score {
            font-size: 24px;
            margin-bottom: 20px;
            color: #4CAF50;
            font-weight: bold;
        }

        .go-home-button {
            padding: 12px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        .go-home-button:hover {
            background-color: #0b7dda;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <h2>ผลการทดสอบของคุณ</h2>
        <div class="score">
            คะแนนที่ได้: <?php echo $score; ?>/5
        </div>
        <a href="home.php">
            <button class="go-home-button">กลับสู่หน้าแรก</button>
        </a>
    </div>
</body>
</html>
