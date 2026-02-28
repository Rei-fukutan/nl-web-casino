<?php
session_start();

// ログインしていない場合は弾く
if (!isset($_SESSION['login_mcid'])) {
    echo "無効なセッションです。<br>自動で画面が切り替わります。";
    echo '<meta http-equiv="refresh" content="3; url=index.php">';
    exit();
}

ini_set('display_errors', 1); 
date_default_timezone_set('Asia/Tokyo');

try {     
    $pdo = new PDO('sqlite:user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die ('DB Error');
}   

// サーバー側で管理している現在のセッションIDを取得
$current_session = session_id();

// このセッションIDで行われた最新の取引データを1件取得する
$sql = "SELECT * FROM t_pay WHERE session = :session ORDER BY id DESC LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':session', $current_session);
$stmt->execute(); 

$row = $stmt->fetch();

if ($row) {
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
    $mcid = htmlspecialchars($row['mcid'], ENT_QUOTES, 'UTF-8');
    $value = (int)$row['value'];
    $ts = htmlspecialchars($row['ts'], ENT_QUOTES, 'UTF-8');
    $division = htmlspecialchars($row['division'], ENT_QUOTES, 'UTF-8');
} else {
    die('取引データが見つかりません。');
}

$pdo  = null;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>手続き完了 - Webカジノ</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #4a90e2;
            --success: #2ecc71;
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
            max-width: 600px;
            width: 90%;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 40px;
            text-align: center;
        }

        .icon-check {
            width: 60px;
            height: 60px;
            background-color: var(--success);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        p {
            color: #777;
            margin-bottom: 30px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            text-align: left;
            background: #f9f9f9;
            border-radius: 8px;
            overflow: hidden;
        }

        .info-table th, .info-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .info-table th {
            color: #777;
            font-weight: normal;
            width: 40%;
        }

        .info-table td {
            font-weight: bold;
            color: #333;
        }

        .info-table tr:last-child th, 
        .info-table tr:last-child td {
            border-bottom: none;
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
            margin-top: 20px;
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
            background: var(--primary);
            animation: load 5s linear forwards;
        }

        @keyframes load {
            to { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon-check">✓</div>
            <h1>手続きが完了しました</h1>
            <p>送金申請を受け付けました。<br>反映までしばらくお待ちください。</p>

            <table class="info-table">
                <tr>
                    <th>申請ID</th>
                    <td>#<?php echo $id; ?></td>
                </tr>
                <tr>
                    <th>MCID</th>
                    <td><?php echo $mcid; ?></td>
                </tr>
                <tr>
                    <th>金額</th>
                    <td style="color: #d32f2f;"><?php echo number_format($value); ?> N</td>
                </tr>
                <tr>
                    <th>入出区分</th>
                    <td><?php echo $division; ?></td>
                </tr>
                <tr>
                    <th>手続き時間</th>
                    <td style="font-size: 14px;"><?php echo $ts; ?></td>
                </tr>
            </table>

            <a href="mypage.php" class="btn">マイページへ戻る</a>
            
            <div class="auto-back">
                5秒後に自動でマイページに移動します
                <div class="loader-bar">
                    <div class="loader-progress"></div>
                </div>
            </div>
        </div>
    </div>
    <meta http-equiv="refresh" content="5; url=mypage.php">
</body>
</html>