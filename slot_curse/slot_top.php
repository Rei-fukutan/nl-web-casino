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

// 3. スロット[Curse]データの取得
$stmt_slot = $pdo->prepare("SELECT * FROM t_curse WHERE mcid = :mcid");
$stmt_slot->execute([':mcid' => $mcid]);
$slot = $stmt_slot->fetch();

if (!$slot) {
    die("スロットデータが見つかりません。運営にお問い合わせください。");
}

$situation = (int)$slot['situation'];
$count = (int)$slot['count'];
$art_count = (int)$slot['art_count'];
$czp = (int)$slot['czp'];
$step = (int)$slot['step'];
$role = $slot['role'];
$rt = (int)$slot['rt'];
$art = (int)$slot['art'];
$get = (int)$slot['get'];
$hit = (int)$slot['hit'];
$log = $slot['log'];

// 4. 当たり（Hit）の判定と演出へのリダイレクト
if ($hit >= 1) {
    header('Location: slot_staging.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スロット[Curse] - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #9b59b6;      /* Curseのテーマカラー（紫） */
            --bg-color: #0f0c1b;     /* ダーク背景 */
            --card-bg: #1c152e;      /* カード背景 */
            --border-color: #3d2a5c; /* ボーダー色 */
            --text-main: #e0e0e0;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at center, #1a0b2e 0%, #000 100%);
            margin: 0;
            padding: 20px;
            color: var(--text-main);
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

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

        .user-status {
            display: flex;
            gap: 20px;
            font-weight: bold;
            font-size: 14px;
            align-items: center;
        }

        .rate-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            background: rgba(28, 21, 46, 0.8);
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            margin-bottom: 25px;
            text-align: center;
            border: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 18px;
            color: #d8b4e2;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            text-align: left;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
        }

        .btn:hover { opacity: 0.8; }

        .btn-outline {
            border: 2px solid #555;
            color: #ccc;
            background: rgba(0,0,0,0.3);
        }
        .btn-outline:hover { background: rgba(255,255,255,0.1); }

        .btn-spin {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            font-size: 20px;
            padding: 15px 50px;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.5);
            border-radius: 50px;
            margin-top: 15px;
            text-shadow: 1px 1px 2px #000;
        }

        /* スロットのモニター部分 */
        .slot-display {
            background: #000;
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 4px solid #2a1b3d;
            height: 320px; /* Curseの情報を表示するため少し高めに設定 */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
            box-shadow: inset 0 0 20px rgba(155, 89, 182, 0.2);
        }

        .status-text {
            min-height: 65px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .role-text {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.4;
        }

        .info-bar {
            background: #111;
            border-radius: 6px;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            border: 1px solid #333;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background: rgba(0,0,0,0.3);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        th { background: rgba(155, 89, 182, 0.15); color: #d8b4e2; font-weight: normal; font-size: 14px;}
        td { font-size: 18px; font-weight: bold; }

        /* 装飾クラス */
        .payout-text { color: #2ecc71; font-size: 18px; }
        .czp-text { color: #9b59b6; font-size: 16px; font-weight: bold; }
        .color-gold { color: #f1c40f; text-shadow: 0 0 5px rgba(241,196,15,0.5); }
        .color-red { color: #e74c3c; font-weight: bold; }
        .color-blue { color: #3498db; }
        .color-void { color: #8e44ad; text-shadow: 0 0 15px #ff00ff; font-weight: 900; }
        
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
                <h2 style="margin:0;"><span class="<?= ($art >= 1) ? 'gaming-text' : 'color-void' ?>">スロット[Curse]</span></h2>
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
            <a href="slot_top_t.php" class="btn btn-outline" style="border-color: #9b59b6; color: #d8b4e2;">4倍レート [Curse・改]</a>
            <a href="slot_top_o.php" class="btn btn-outline" style="border-color: #e67e22; color: #f39c12;">10倍レート [Curse・絶]</a>
        </div>

        <div class="card">
            <div class="slot-display">
                <div class="status-text">
                    <?php
                    if($situation == 0) echo "<div><span class='color-text-main' style='font-size:22px;'>通常</span></div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 1) echo "<div><span class='gaming-text' style='font-size:22px;'>レギュラーボーナス</span></div><div class='color-gold'>残 : ".(5 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 2) echo "<div><span class='gaming-text' style='font-size:22px;'>ビッグボーナス</span></div><div class='color-gold'>残 : ".(10 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 3) echo "<div><span class='gaming-text' style='font-size:22px;'>ハイパーボーナス</span></div><div class='color-gold'>残 : ".(20 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 4) echo "<div><span class='color-void' style='font-size:22px;'>Curse Zone</span></div><div class='color-red'>残 : ".(10 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 5) echo "<div><span class='color-red' style='font-size:20px;'>NEXT >>> CZ Judge</span></div><div class='color-blue'>成功期待度 : {$step}0%</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 6) echo "<div><span class='gaming-text' style='font-size:26px;'>Curse RUSH</span></div><div class='gaming-text'>残 : {$art}G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 7) echo "<div><span style='font-size:18px;'>通常</span> <span class='color-blue'>(RUSH直撃 確率3倍中)</span></div><div class='color-blue'>残 : ".(500 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 8) echo "<div><span class='color-red' style='font-size:20px;'>NEXT >>> CZ Judge</span></div><div class='color-blue'>成功期待度 : {$step}0%</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 9) echo "<div><span class='color-void' style='font-size:26px;'>Void Zone</span></div><div class='color-blue'>継続期待度 : 80%OVER</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    if($situation == 10) echo "<div><span class='gaming_font' style='font-size:26px;'>Heaven Zone</span></div><div class='color-blue'>継続期待度 : 90%OVER</div><div class='color-gold'>残 : ".(5 - $count)."G</div><hr style='border-color:#333; width:100%; margin:10px 0 0 0;'>";
                    ?>
                </div>

                <div class="role-text">
                    <div>
                        <?php
                        switch ($role) {
                            case "None": echo "<span style='color:#7f8c8d;'>ハズレ</span>"; break;
                            case "Bell": echo "<span class='color-blue'>ベル</span><br><span class='payout-text'>+300,000 N</span><br><span class='czp-text'>+1 CZP</span>"; break;
                            case "Replay": echo "<span class='color-blue'>リプレイ</span><br><span style='color:#aaa; font-size:18px;'>1 more</span><br><span class='czp-text'>+1 CZP</span>"; break;
                            case "10CZP": echo "<span class='color-red'>CZPリプレイ 10</span><br><span class='czp-text'>+10 CZP</span>"; break;
                            case "100CZP": echo "<span class='color-red'>CZPリプレイ 100</span><br><span class='czp-text'>+100 CZP</span>"; break;
                            case "300CZP": echo "<span class='color-red'>CZPリプレイ 300</span><br><span class='czp-text'>+300 CZP</span>"; break;
                            case "500CZP": echo "<span class='color-red'>CZPリプレイ 500</span><br><span class='czp-text'>+500 CZP</span>"; break;
                            case "Bonus": echo "<span class='gaming-text'>ボーナス当選！</span><br><span style='font-size:16px; color:#aaa; font-weight:normal;'>「{$log}」</span>"; break;
                            case "B_Bell10": echo "<span class='color-blue'>10CZP ボーナスベル</span><br><span class='payout-text'>+700,000 N</span><br><span class='czp-text'>+10 CZP</span>"; break;
                            case "B_Bell50": echo "<span class='color-blue'>50CZP ボーナスベル</span><br><span class='payout-text'>+700,000 N</span><br><span class='czp-text'>+50 CZP</span>"; break;
                            case "B_Bell100": echo "<span class='color-blue'>100CZP ボーナスベル</span><br><span class='payout-text'>+700,000 N</span><br><span class='czp-text'>+100 CZP</span>"; break;
                            case "B_Bell500": echo "<span class='color-blue'>500CZP ボーナスベル</span><br><span class='payout-text'>+700,000 N</span><br><span class='czp-text'>+500 CZP</span>"; break;
                            case "B_Bell1000": echo "<span class='color-blue'>1000CZP ボーナスベル</span><br><span class='payout-text'>+700,000 N</span><br><span class='czp-text'>+1000 CZP</span>"; break;
                            case "CZ_None": echo "<span class='color-red'>ハズレ</span>"; break;
                            case "Step1": echo "<span class='czp-text'>+1 STEP</span>"; break;
                            case "Step2": echo "<span class='czp-text'>+2 STEP</span>"; break;
                            case "Step3": echo "<span class='czp-text'>+3 STEP</span>"; break;
                            case "Step10": echo "<span class='gaming-text'>+MAX STEP</span>"; break;
                            case "JudgeNone": echo "<span class='color-blue'>Curse Zone 失敗...</span>"; break;
                            case "JudgeHit": echo "<span class='gaming-text'>Curse Zone 成功！<br>Curse RUSH 突入！</span>"; break;
                            case "JudgeVoid": echo "<span class='color-void'>Void Zone 突入！</span>"; break;
                            case "JudgeHeaven": echo "<span class='gaming_font'>Heaven Zone 突入！</span>"; break;
                            case "VoidEND": echo "<span class='color-blue'>Void Zone 終了...</span>"; break;
                            case "HeavenNone": echo "<span class='color-blue'>ハズレ</span>"; break;
                            case "ART": 
                                if($situation == 6) echo "<span class='gaming-text'>Curse RUSH 突入！</span>";
                                else echo "<span class='gaming-text'>Curse RUSH +200G</span>";
                                break;
                        }
                        
                        // G数上乗せ
                        $g_plus_list = ['GPlus10'=>10, 'GPlus20'=>20, 'GPlus30'=>30, 'GPlus50'=>50, 'GPlus100'=>100, 'GPlus200'=>200, 'HGPlus30'=>30, 'HGPlus50'=>50, 'HGPlus100'=>100, 'HGPlus200'=>200, 'HGPlus300'=>300, 'HGPlus500'=>500];
                        if (array_key_exists($role, $g_plus_list)) {
                            $cls = ($g_plus_list[$role] >= 100) ? 'gaming-text' : 'color-gold';
                            echo "<span class='{$cls}'>Curse RUSH +{$g_plus_list[$role]}G</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="info-bar">
                    <div style="color: #aaa;">
                        <?php
                        if($situation == 4 || $situation == 5 || $situation == 8) {
                            if($step >= 10){
                                echo "<h3><span class=\"gaming_font\"><b>STEP Lv.MAX</b></span></h3>";
                            }
                            elseif($step >= 8){
                                echo "<h3><font color=\"#aa44aa\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 6){
                                echo "<h3><font color=\"#cc3333\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 4){
                                echo "<h3><font color=\"#22bb22\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            elseif($step >= 2){
                                echo "<h3><font color=\"#3333cc\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                            else{
                                echo "<h3><font color=\"#ffffff\"><b>STEP Lv.$step/10</b></font></h3>";
                            }
                        } else {
                            $max_czp = ($art >= 1) ? 300 : 1000;
                            if($czp < $max_czp) {
                                echo "CZP: <span class='czp-text'>{$czp} / {$max_czp}</span>";
                            } else {
                                echo "<span class='czp-text'>CZP: MAX</span> <span class='gaming-text' style='font-size:12px;'>CZ待機中</span>";
                            }
                        }
                        ?>
                    </div>
                    <?php if($art >= 1 && $situation != 6): ?>
                        <div style="color: #666;"><del>ART残 : <?php echo $art; ?>G</del> <span class="gaming-text" style="font-size:12px;">STOP</span></div>
                    <?php endif; ?>
                </div>
            </div>

            <p style="color: #888; font-weight: bold; margin: 0;">1プレイ 150,000 N</p>
            <form action="slot.php" method="POST" style="margin:0;">
                <button type="submit" class="btn btn-spin">SPIN !!</button>
            </form>
        </div>

        <div class="card">
            <h3 class="card-title">データカウンター</h3>
            <table>
                <tr>
                    <th><?= ($art >= 1) ? '<span class="gaming-text">ボーナス/CZ間 回転数</span>' : 'ボーナス/CZ間 回転数' ?></th>
                    <th><?= ($art >= 1) ? '<span class="gaming-text">RUSH間 回転数</span>' : 'Curse RUSH間 回転数' ?></th>
                    <?php if($art >= 1) echo "<th><span class='gaming-text'>総獲得</span></th>"; ?>
                </tr>
                <tr>
                    <td style="color: #d8b4e2;"><?= $count ?> 回</td>
                    <td style="color: #d8b4e2;"><?= $art_count ?> 回</td>
                    <?php if($art >= 1) echo "<td class='color-gold'>".number_format($get)." N</td>"; ?>
                </tr>
            </table>
        </div>

    </div>
</body>
</html>