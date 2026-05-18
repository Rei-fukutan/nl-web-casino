<?php
session_start();
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. セキュアなログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header("Location: ../login_form.php");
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
$current_session = session_id();

// 2. ユーザーデータの取得
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = :mcid");
$stmt->execute([':mcid' => $mcid]);
$user = $stmt->fetch();

if (!$user || $user['session'] !== $current_session) {
    header("Location: ../login_form.php");
    exit();
}

$never = (int)$user['never'];
$fpt = (int)$user['fpt'];
$vippt = (int)$user['vippt'];
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// 3. パチンコ[Roar]データの取得
$stmt_pachi = $pdo->prepare("SELECT * FROM t_roar_t WHERE mcid = :mcid");
$stmt_pachi->execute([':mcid' => $mcid]);
$pachi = $stmt_pachi->fetch();

if (!$pachi) {
    die("パチンコデータが見つかりません。運営にお問い合わせください。");
}

$mode = (int)$pachi['mode'];
$situation = (int)$pachi['situation'];
$count = (int)$pachi['count'];
$role = $pachi['role'];
$rt = (int)$pachi['rt'];
$get = (int)$pachi['get'];
$hit = (int)$pachi['hit'];

// ★クラッシュの原因を修正！
// 演出発生時（$hit >= 1）のみ staging.php へリダイレクトさせる
if ($hit >= 1) {
    header('Location: staging_t.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャンパチ[ロアー・改] - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #e74c3c;      
            --bg-color: #111;        
            --card-bg: #1c1c1c;      
            --border-color: #4a2323; 
            --text-main: #e0e0e0;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at center, #2a0808 0%, #000 100%);
            margin: 0;
            padding: 20px;
            color: var(--text-main);
            min-height: 100vh;
        }

        .container { max-width: 800px; margin: 0 auto; }

        .header-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 4px solid var(--primary);
            border-left: 1px solid var(--border-color);
            border-right: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; align-items: center; }

        .rate-nav {
            display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;
            background: rgba(28, 28, 28, 0.8); padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);
        }

        .card {
            background: var(--card-bg); border-radius: 12px; padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); margin-bottom: 25px;
            text-align: center; border: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 18px; color: #ff7979; margin-top: 0; margin-bottom: 20px;
            border-bottom: 2px solid var(--border-color); padding-bottom: 10px; text-align: left;
        }

        .btn {
            display: inline-block; padding: 8px 15px; border-radius: 6px; border: none;
            font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; transition: all 0.2s;
        }
        .btn:hover { opacity: 0.8; }
        .btn-outline { border: 2px solid #555; color: #ccc; background: rgba(0,0,0,0.3); }
        .btn-outline:hover { background: rgba(255,255,255,0.1); }

        .btn-spin {
            background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; font-size: 20px;
            padding: 15px 50px; box-shadow: 0 4px 15px rgba(192, 57, 43, 0.5);
            border-radius: 50px; margin-top: 15px; text-shadow: 1px 1px 2px #000;
        }

        .pachi-display {
            background: #000; color: white; border-radius: 10px; padding: 20px;
            margin-bottom: 20px; border: 4px solid #3d1b1b; height: 300px;
            display: flex; flex-direction: column; justify-content: space-between;
            box-sizing: border-box; box-shadow: inset 0 0 20px rgba(231, 76, 60, 0.2);
        }

        .status-text { min-height: 70px; width: 100%; display: flex; flex-direction: column; justify-content: flex-end; }
        .role-text { font-size: 24px; font-weight: bold; margin: 0; flex-grow: 1; display: flex; flex-direction: column; justify-content: center; line-height: 1.4; }
        .info-bar { background: #111; border-radius: 6px; padding: 10px; display: flex; justify-content: space-between; border: 1px solid #333; font-size: 14px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; background: rgba(0,0,0,0.3); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid var(--border-color); text-align: center; }
        th { background: rgba(231, 76, 60, 0.15); color: #ff7979; font-weight: normal; font-size: 14px;}
        td { font-size: 20px; font-weight: bold; }

        .color-gold { color: #f1c40f; text-shadow: 0 0 5px rgba(241,196,15,0.5); }
        .color-red { color: #e74c3c; font-weight: bold; text-shadow: 0 0 10px rgba(231,76,60,0.5); }
        .color-blue { color: #3498db; }
        .color-cyan { color: #11ffff; }
        .color-pink { color: #ff11ff; }
        .payout-text { color: #11ff11; font-size: 20px; }
        
        .gaming-text {
            background: linear-gradient(45deg, #ff0000, #ffff00, #00ff00, #0000ff, #ff0000);
            -webkit-background-clip: text; color: transparent;
            animation: rainbow 3s linear infinite; background-size: 400%; font-weight: 900;
        }
        @keyframes rainbow { 0% { background-position: 0% 50%; } 100% { background-position: 100% 50%; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0;"><span class="<?= ($situation == 6) ? 'gaming-text' : 'color-red' ?>">チャンパチ[ロアー・改]</span></h2>
                <div style="font-size:14px; margin-top:5px; color:#aaa;">《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></div>
            </div>
            <div class="user-status">
                <div>N: <span style="color:#f1c40f;"><?php echo number_format($never); ?></span></div>
                <div>fpt: <span style="color:#e74c3c;"><?php echo number_format($fpt); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline">マイページ</a>
            </div>
        </div>

        <div class="rate-nav">
            <span style="line-height: 35px; font-weight: bold; color: #888;">他の台へ移動:</span>
            <a href="roar_top.php" class="btn btn-outline" style="border-color: #e74c3c; color: #e74c3c;">1倍レート [ロアー]</a>
            <a href="roar_top_o.php" class="btn btn-outline" style="border-color: #e67e22; color: #e67e22;">10倍レート [ロアー・絶]</a>
        </div>

        <div class="card">
            <div class="pachi-display">
                <div class="status-text">
                    <?php
                    if($situation == 0) echo "<div><span class='color-text-main' style='font-size:22px;'><b>通常時</b></span></div><div>通常</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 1) echo "<div><span class='color-text-main' style='font-size:22px;'><b>通常時</b></span></div><div>SPIN発生！</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 2) echo "<div><span class='gaming-text' style='font-size:22px;'>FEVER ROUND.{$count}</span></div><div class='gaming-text'>残 : ".(3 - $count)."R</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 3) echo "<div><span class='color-red' style='font-size:22px;'>RUSH CHALLENGE</span></div><div class='color-red'>成功期待度 : 59%</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 4) echo "<div><span class='gaming-text' style='font-size:22px;'>SPECIAL FEVER ROUND.{$count}</span></div><div class='gaming-text'>残 : ".(10 - $count)."R</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 5) echo "<div><span class='color-blue' style='font-size:18px;'><b>SPIN ASSIST 発動中 / 消費ネバー0</b></span></div><div class='color-blue'><b>残 : {$rt}G</b></div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 6) echo "<div><span class='gaming-text' style='font-size:16px;'><b>SPIN ASSIST 発動中 / 当選確変中 / 消費ネバー0</b></span></div><div class='gaming-text'><b>残 : {$rt}G</b></div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    ?>
                </div>

                <div class="role-text">
                    <div>
                        <?php
                        if ($role == "None" || $role == "SpinNone" || $role == "RushNone") {
                            echo "<span style='color:#7f8c8d;'>ハズレ</span>";
                        } else if ($role == "Spin") {
                            echo "<span class='color-blue'>Spin</span><br><span style='color:#aaa; font-size:18px;'>1 more</span>";
                        } else if ($role == "Reward") {
                            echo "<span class='color-cyan'>FEVER </span><br><span class='payout-text'>+8,000,000 N</span>";
                        } else if ($role == "Miss") {
                            echo "<span class='color-pink'>残念... RUSH CHALLENGE失敗...</span>";
                        } else if ($role == "RUSH") {
                            echo "<span class='gaming-text'>RUSH獲得！！</span>";
                        } else {
                            echo "<span style='color:#555;'>待機中...</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="info-bar">
                    <div style="color: #aaa;">
                        状態: <span class="<?= ($situation == 6) ? 'color-gold' : 'color-text-main' ?>">
                            <?= ($situation == 6) ? '確変中' : '通常' ?>
                        </span>
                    </div>
                    <?php if($get > 0): ?>
                        <div class="color-gold">獲得: <?= number_format($get) ?> N</div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($situation == 2 || $situation == 4): ?>
                <p style="color: #ff7979; font-weight: bold; margin: 0;">ボーナス消化中 (消費 0 N)</p>
                <form action="play_t.php" method="POST" style="margin:0;">
                    <button id="playBtn" type="submit" class="btn btn-spin" style="background: linear-gradient(135deg, #e74c3c, #900);">V</button>
                </form>
            <?php elseif ($situation == 3): ?>
                <p style="color: #3498db; font-weight: bold; margin: 0;">運命のジャッジ (消費 0 N)</p>
                <form action="play_t.php" method="POST" style="margin:0;">
                    <button id="playBtn" type="submit" class="btn btn-spin" style="background: linear-gradient(135deg, #8e44ad, #3498db);">PUSH</button>
                </form>
            <?php else: ?>
                <p style="color: #888; font-weight: bold; margin: 0;">1回 1,000,000 N</p>
                <form action="play_t.php" method="POST" style="margin:0;">
                    <button id="playBtn" type="submit" class="btn btn-spin">PLAY</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3 class="card-title">データカウンター</h3>
            <table>
                <tr>
                    <th>回転数</th>
                    <?php if($situation >= 2) echo "<th>総獲得</th>"; ?>
                </tr>
                <tr>
                    <td style="color: #e0e0e0;"><?= $count ?> 回</td>
                    <?php if($situation >= 2) echo "<td class='color-gold'>".number_format($get)." N</td>"; ?>
                </tr>
            </table>
        </div>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            const btn = document.getElementById('playBtn');
            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.style.opacity = '0.5';
                    btn.style.pointerEvents = 'none';
                    btn.innerHTML = '通信中...';
                });
            }
        });
    </script>
</body>
</html>