<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #1a2a3a 0%, #0d1b2a 40%, #050811 100%);
            color: #e0f2fe;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(30, 58, 138, 0.3) 0%, transparent 50%);
            pointer-events: none;
        }
        .container {
            background: rgba(13, 27, 42, 0.75);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(56, 189, 248, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6), 0 0 15px rgba(56, 189, 248, 0.1);
            max-width: 400px;
            width: 90%;
            z-index: 1;
        }
        .wishbone-img {
            width: 100%;
            max-width: 280px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .icon-decor {
            font-size: 1.5rem;
            margin: 10px 0;
            color: #7dd3fc;
            text-shadow: 0 0 8px rgba(125, 211, 252, 0.5);
        }
        .user-welcome {
            font-size: 1.3rem;
            margin-bottom: 20px;
            font-weight: 500;
        }
        a {
            display: inline-block;
            text-decoration: none;
            color: #0d1b2a;
            background: linear-gradient(135deg, #38bdf8, #7dd3fc);
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.3);
        }
        a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.5);
            background: linear-gradient(135deg, #7dd3fc, #bae6fd);
        }
    </style>
</head>
<body>
    
    <?php
        session_start();

        // ถ้าเกิดว่าไม่มี session = ยังไม่ได้ login
        if(!isset($_SESSION["username"])){
            header("location: login.php");
            exit;
        }
    ?>

    <div class="container">
        <!-- ลิงก์รูปภาพ Wishbone -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWc4lIyTg6DkuGNejLmpgokMttrHL0vbFwsFI28h19Aw&s" alt="Wishbone Album" class="wishbone-img">
        
        <div class="icon-decor">🍀 🦴 🍀</div>

        <div class="user-welcome">
            สวัสดีคุณ <?= $_SESSION["username"] ?>
        </div>

        <a href="logout.php">logout</a>
    </div>

</body>
</html>