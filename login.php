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
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #1a2a3a 0%, #0d1b2a 40%, #050811 100%);
            color: #e0f2fe;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 30% 20%, rgba(56, 189, 248, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 70% 80%, rgba(30, 58, 138, 0.25) 0%, transparent 50%);
            pointer-events: none;
        }
        .login-card {
            background: rgba(13, 27, 42, 0.8);
            backdrop-filter: blur(12px);
            padding: 35px 30px;
            border-radius: 20px;
            border: 1px solid rgba(56, 189, 248, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6), 0 0 15px rgba(56, 189, 248, 0.1);
            width: 100%;
            max-width: 360px;
            text-align: center;
            z-index: 1;
        }
        .wishbone-img {
            width: 100%;
            max-width: 220px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .icon-decor {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #7dd3fc;
            text-shadow: 0 0 8px rgba(125, 211, 252, 0.5);
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            text-align: left;
        }
        label {
            font-size: 0.9rem;
            color: #93c5fd;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 15px;
        }
        label:first-of-type {
            margin-top: 0;
        }
        input[type="text"], input[type="password"] {
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.3);
            background: rgba(255, 255, 255, 0.1);
        }
        br {
            display: none;
        }
        button {
            margin-top: 25px;
            padding: 12px;
            background: linear-gradient(135deg, #38bdf8, #7dd3fc);
            border: none;
            border-radius: 25px;
            color: #0d1b2a;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.3);
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.5);
            background: linear-gradient(135deg, #7dd3fc, #bae6fd);
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        <!-- ลิงก์รูปภาพ Wishbone -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWc4lIyTg6DkuGNejLmpgokMttrHL0vbFwsFI28h19Aw&s" alt="Wishbone Album" class="wishbone-img">

        <div class="icon-decor">🍀 🦴 🍀</div>

        <form action="check_login.php" method="post">
            
            <label for="">username</label>
            <input type="text" name="username"> <br>

            <label for="">password</label>
            <input type="password" name="password"> <br>

            <button>login</button>

        </form>
    </div>

</body>
</html>