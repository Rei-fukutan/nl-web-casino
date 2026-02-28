<?php
session_start();

// 関数ファイルを読み込む
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB Error');
}

$mcid = $_SESSION['login_mcid'];

// 2. ユーザーデータの取得
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = ?");
$stmt->execute([$mcid]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../login_form.php');
    exit();
}

// 3. 名前色（namespan）の所有状況を取得
$stmt_span = $pdo->prepare("SELECT * FROM t_namespan WHERE mcid = ?");
$stmt_span->execute([$mcid]);
$spans = $stmt_span->fetch();

// 所有している名前色のリストを定義（データベースの列名と表示名のセット）
$available_spans = [
    'namespan_01' => ['class' => 'vip', 'name' => 'VIP'],
    'namespan_02' => ['class' => 'gold', 'name' => 'ゴールド'],
    'namespan_03' => ['class' => 'gaming_font', 'name' => 'レインボー'],
    'namespan_04' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_05' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_06' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_07' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_08' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_09' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
    'namespan_10' => ['class' => 'example', 'name' => 'example'], // 追加の名前色があればここに定義
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>名前色変更 - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #4a90e2;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .current-status {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .color-list {
            display: grid;
            gap: 15px;
        }

        .color-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            transition: background 0.2s;
        }

        .color-item:hover {
            background-color: #fafafa;
        }

        .preview-text {
            font-size: 18px;
            font-weight: bold;
        }

        .btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            color: #777;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>名前色の変更</h1>
            
            <div class="current-status">
                <p style="margin: 0; font-size: 14px; color: #777;">現在の表示</p>
                <div class="preview-text <?php echo htmlspecialchars($user['name_span']); ?>">
                    <?php echo htmlspecialchars($mcid); ?>
                </div>
            </div>

            <div class="color-list">
                <div class="color-item">
                    <span class="preview-text" style="color:#333;">デフォルト</span>
                    <form action="namespan_update.php" method="POST">
                        <input type="hidden" name="namespan" value="">
                        <button type="submit" class="btn">適用</button>
                    </form>
                </div>

                <?php
                if ($spans) {
                    foreach ($available_spans as $key => $info) {
                        // データベースで「1（所有）」になっているものだけ表示
                        if (isset($spans[$key]) && $spans[$key] == 1) {
                            ?>
                            <div class="color-item">
                                <span class="preview-text <?php echo $info['class']; ?>">
                                    <?php echo $info['name']; ?>
                                </span>
                                <form action="namespan_update.php" method="POST">
                                    <input type="hidden" name="namespan" value="<?php echo $info['class']; ?>">
                                    <button type="submit" class="btn">適用</button>
                                </form>
                            </div>
                            <?php
                        }
                    }
                }
                ?>
            </div>

            <a href="../mypage.php" class="btn-back">マイページへ戻る</a>
        </div>
    </div>
</body>
</html>