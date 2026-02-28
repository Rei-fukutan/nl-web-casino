<?php
session_start();

// ログインチェック（ログインしていない場合はトップへ）
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>所持fpt不足 - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #4a90e2;
            --danger: #e74c3c;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-main: #333333;
            --border-color: #eaeaea;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 500px;
            width: 90%;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 40px;
            text-align: center;
        }

        .icon-error {
            width: 60px;
            height: 60px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 20px;
            font-weight: bold;
        }

        h1 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: bold;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .auto-back {
            margin-top: 25px;
            font-size: 13px;
            color: #aaa;
        }

        .loader-bar {
            height: 4px;
            width: 100%;
            background: #eee;
            margin-top: 15px;
            border-radius: 2px;
            overflow: hidden;
        }

        .loader-progress {
            height: 100%;
            width: 0%;
            background: var(--danger);
            animation: load 3s linear forwards;
        }

        @keyframes load {
            to { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon-error">!</div>
            <h1>所持fptが不足しています</h1>
            <p>
                アイテムや称号を購入するには、<br>
                fptが不足しています。<br>
                fptを獲得した後に再度お試しください。
            </p>

            <a href="../mypage.php" class="btn">マイページへ戻る</a>
            
            <div class="auto-back">
                3秒後に自動で戻ります
                <div class="loader-bar">
                    <div class="loader-progress"></div>
                </div>
            </div>
        </div>
    </div>
    <meta http-equiv="refresh" content="3; url=../mypage.php">
</body>
</html>