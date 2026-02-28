<?php
session_start();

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

$mcid_session = $_SESSION['login_mcid'];

// 2. ユーザーデータの取得
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = :mcid");
$stmt->bindValue(':mcid', $mcid_session);
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../login_form.php');
    exit();
}

$mcid = htmlspecialchars($user['mcid'], ENT_QUOTES, 'UTF-8');
$set_trophy = $user['set_trophy']; // HTMLタグを含むためエスケープしない
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// 3. 称号の所有状況を取得
$stmt_t = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = :mcid");
$stmt_t->bindValue(':mcid', $mcid_session);
$stmt_t->execute();
$trophies = $stmt_t->fetch();

// 4. 所有可能な称号の定義リスト
// 'カラム名' => '実際に表示・保存されるHTMLタグ'
$available_trophies = [
    'trophy_100000' => '新人',
    'trophy_100001' => '<font color="#ff44ff">Idea Suppoter</font>',
    'trophy_100002' => '<font color="#22ff22">先行プレイヤー</font>',
    'trophy_200000' => 'ギャンブラー',
    'trophy_300000' => '<span class="cold"><b>S JP</b></span>',
    'trophy_300001' => '<span class="hot"><b>L JP</b></span>',
    'trophy_300002' => '<span class="gold"><b>JPの支配者</b></span>',
    'trophy_400000' => '<span class="gold"><b>一等星</b></span>',
    'trophy_500000' => '<span class="purple"><b>Void</b></span>',
    'trophy_500004' => '<span class="purple"><b>Out Void</b></span>',
    'trophy_500001' => '<span class="metal_purple"><b>True Void</b></span>',
    'trophy_500002' => '<span class="metal_darkpurple"><b>我に従え</b></span>',
    'trophy_500005' => '<span class="metal_darkpurple"><b>オレンジ君</b></span>',
    'trophy_500003' => '<span class="gaming_font">絶対遵守</span>',
    'trophy_600000' => '<span class="roar">逃げちゃダメだ</span>',
    'trophy_600002' => '<span class="roar">あんたバカァ？</span>',
    'trophy_600001' => '<span class="gaming_font">未来への咆哮</span>',
    'trophy_700000' => '<span class="gold"><b>50億円欲しい！</b></span>',
    'trophy_700001' => '<span class="metal_purple">マナサプライヤー</span>',
    'trophy_700002' => '<span class="metal_red">一石三鳥</span>',
    'trophy_800000' => '<font color="#BE3232">FPT</font>',
    'trophy_900000' => '<span class="rainbowanimation"><b>Administrator</b></span>',
    'trophy_900001' => '<span class="vip"><b>VIP</b></span>',
    'trophy_900002' => '<span class="gold"><b>Premium</b></span>',
    'trophy_900003' => '<span class="gaming_font"><b>諭吉の一撃</b></span>'
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>称号選択 - Webカジノ</title>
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

        .current-status p {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #777;
        }

        .preview-text {
            font-size: 20px;
        }

        .trophy-list {
            display: grid;
            gap: 15px;
        }

        .trophy-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #fff;
            transition: background 0.2s;
        }

        .trophy-item:hover {
            background-color: #fafafa;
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
            transition: opacity 0.2s;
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

        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>称号の変更</h1>
            
            <div class="current-status">
                <p>現在の表示</p>
                <div class="preview-text">
                    《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span>
                </div>
            </div>

            <h3 style="color: #2c3e50; font-size: 18px; margin-bottom: 15px; text-align: left;">選択可能な称号</h3>
            
            <div class="trophy-list">
                <?php
                if ($trophies) {
                    $has_trophy = false;
                    foreach ($available_trophies as $key => $html_value) {
                        // データベースで「1（所有済み・装備可能）」になっている称号だけ表示
                        if (isset($trophies[$key]) && $trophies[$key] == 1) {
                            $has_trophy = true;
                            ?>
                            <div class="trophy-item">
                                <span class="preview-text">
                                    <?php echo $html_value; ?>
                                </span>
                                <form action="trophy_update.php" method="POST" style="margin: 0;">
                                    <input type="hidden" name="trophy" value="<?php echo htmlspecialchars($html_value, ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" class="btn">変更</button>
                                </form>
                            </div>
                            <?php
                        }
                    }
                    if (!$has_trophy) {
                        echo '<p style="color:#777;">現在変更できる称号がありません。</p>';
                    }
                }
                ?>
            </div>

            <a href="../mypage.php" class="btn-back">マイページへ戻る</a>
        </div>
    </div>
</body>
</html>