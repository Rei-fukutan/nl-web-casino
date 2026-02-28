<?php
session_start();
include '../function/function.php';

// 1. ログインチェック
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
    <title>S JP当選！(10倍) - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --gold: #d4af37;
            --gold-light: #f1c40f;
            --bg-color: #0c0d0e;
            --card-bg: #1c1e22;
            --text-main: #ffffff;
            --rainbow: linear-gradient(to right, #ff2400, #e81d1d, #e8b21d, #eeff00, #39ff14, #00fffb, #0047ff, #9400d3, #ff00c8, #ff2400);
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at center, #2c3e50 0%, #000000 100%);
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
            box-shadow: 0 0 70px rgba(212, 175, 55, 0.4);
            padding: 50px 40px;
            text-align: center;
            border: 3px solid var(--gold);
            animation: card-appear 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        /* 10倍レート用の装飾 */
        .card::after {
            content: "10x RATE WIN";
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 12px;
            font-weight: bold;
            color: var(--gold);
            letter-spacing: 2px;
        }

        @keyframes card-appear {
            from { transform: scale(0.5) rotateX(-30deg); opacity: 0; }
            to { transform: scale(1) rotateX(0); opacity: 1; }
        }

        .icon-win {
            font-size: 70px;
            margin-bottom: 20px;
            filter: drop-shadow(0 0 15px var(--gold-light));
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-25px);}
            60% {transform: translateY(-12px);}
        }

        h1 {
            font-size: 42px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
            background: linear-gradient(to bottom, #fff 20%, var(--gold-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .payout-box {
            background: rgba(0,0,0,0.4);
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
            border: 1px solid var(--gold);
            box-shadow: inset 0 0 20px rgba(212, 175, 55, 0.2);
        }

        .payout-label {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .payout-value {
            font-size: 36px;
            font-weight: bold;
            color: var(--gold-light);
            text-shadow: 0 0 15px rgba(241, 196, 15, 0.6);
        }

        .fpt-bonus {
            color: #ff4757;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 0 0 10px rgba(255, 71, 87, 0.4);
        }

        .trophy-notice {
            background: linear-gradient(45deg, #ff66ff, #8e44ad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 35px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(to bottom, var(--gold-light), var(--gold));
            color: #000;
            text-decoration: none;
            padding: 18px 50px;
            border-radius: 50px;
            font-weight: 900;
            font-size: 18px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.4);
        }

        .btn:hover {
            transform: scale(1.08);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .loader-bar {
            height: 6px;
            width: 100%;
            background: #333;
            margin-top: 40px;
            border-radius: 3px;
            overflow: hidden;
        }

        .loader-progress {
            height: 100%;
            width: 0%;
            background: var(--gold);
            animation: load 10s linear forwards;
        }

        @keyframes load { to { width: 100%; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon-win">💎</div>
            <h1>S JP 当選！</h1>
            
            <div class="payout-box">
                <div class="payout-label">10倍レート賞金</div>
                <div class="payout-value"><?php echo number_format($pay); ?> N</div>
            </div>

            <div class="fpt-bonus">+10,000 fpt</div>
            
            <div class="trophy-notice">
                称号が購入可能になりました！
            </div>

            <a href="jpgt_top_o.php" class="btn">ガチャトップへ戻る</a>
            
            <div class="loader-bar">
                <div class="loader-progress"></div>
            </div>
            <p style="font-size: 13px; color: #888; margin-top: 15px;">10秒後に自動で戻ります</p>
        </div>
    </div>
    <meta http-equiv="refresh" content="10; url=jpgt_top_o.php">
</body>
</html>