<?php
session_start();
include '../function/function.php';

// ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

// URLからの当選金額（pay）を取得
$pay = (int)($_GET['pay'] ?? 0);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L JP当選！ - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --accent: #e74c3c; /* エネルギッシュな赤 */
            --accent-light: #ff7675;
            --bg-color: #0c0d0e;
            --card-bg: #1c1e22;
            --text-main: #ffffff;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at center, #3d1b1b 0%, #000000 100%);
            color: var(--text-main);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
        }

        .container {
            max-width: 600px;
            width: 90%;
            perspective: 1000px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 0 50px rgba(231, 76, 60, 0.3);
            padding: 50px 40px;
            text-align: center;
            border: 2px solid var(--accent);
            animation: card-appear 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes card-appear {
            from { transform: scale(0.5) rotateX(-30deg); opacity: 0; }
            to { transform: scale(1) rotateX(0); opacity: 1; }
        }

        .icon-win {
            font-size: 60px;
            margin-bottom: 20px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); filter: drop-shadow(0 0 0px var(--accent)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 15px var(--accent)); }
            100% { transform: scale(1); filter: drop-shadow(0 0 0px var(--accent)); }
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-light);
        }

        .payout-box {
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            padding: 20px;
            margin: 30px 0;
            border-left: 5px solid var(--accent);
        }

        .payout-label {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 5px;
        }

        .payout-value {
            font-size: 32px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
        }

        .fpt-bonus {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .trophy-notice {
            background: linear-gradient(45deg, #ffcc33, #e74c3c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(to bottom, var(--accent-light), var(--accent));
            color: #fff;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .loader-bar {
            height: 4px;
            width: 100%;
            background: #333;
            margin-top: 30px;
            border-radius: 2px;
            overflow: hidden;
        }

        .loader-progress {
            height: 100%;
            width: 0%;
            background: var(--accent);
            animation: load 10s linear forwards;
        }

        @keyframes load { to { width: 100%; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon-win">🔥</div>
            <h1>L JP 当選！</h1>
            
            <div class="payout-box">
                <div class="payout-label">当選金額獲得</div>
                <div class="payout-value"><?php echo number_format($pay); ?> N</div>
            </div>

            <div class="fpt-bonus">+1,000 fpt</div>
            
            <div class="trophy-notice">
                称号が購入可能になりました！
            </div>

            <a href="jpgt_top.php" class="btn">ガチャトップへ戻る</a>
            
            <div class="loader-bar">
                <div class="loader-progress"></div>
            </div>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">10秒後に自動で戻ります</p>
        </div>
    </div>
    <meta http-equiv="refresh" content="10; url=jpgt_top.php">
</body>
</html>