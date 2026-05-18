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
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// 3. Fortressデータの取得
$stmt_slot = $pdo->prepare("SELECT * FROM t_fortress WHERE mcid = :mcid");
$stmt_slot->execute([':mcid' => $mcid]);
$slot = $stmt_slot->fetch();

if (!$slot) {
    $pdo->prepare("INSERT INTO t_fortress (mcid) VALUES (:mcid)")->execute([':mcid' => $mcid]);
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();
}

// データベースの各値を変数に格納
$situation = (int)$slot['situation'];
$count = (int)$slot['count'];
$role = $slot['role'];
$get = (int)$slot['get'];
$pt_red = (int)$slot['pt_red'];
$pt_green = (int)$slot['pt_green'];
$pt_blue = (int)$slot['pt_blue'];
$lamp_red = (int)$slot['lamp_red'];
$lamp_green = (int)$slot['lamp_green'];
$lamp_blue = (int)$slot['lamp_blue'];
$attack_g = (int)$slot['attack_g'];
$bonus_get = (int)$slot['bonus_get'];
$cz_state = isset($slot['cz_state']) ? (int)$slot['cz_state'] : 0; // CZ用の状態管理

// 消費ネバーの設定（通常・CZは30万、ST・アタック・発展は0）
$consume_n = ($situation <= 3) ? 300000 : 0;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スロット[Fortress] - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --bg-color: #0a0a0a;        
            --card-bg: #1a1a1a;      
            --border-color: #333; 
            --text-main: #e0e0e0;
            --color-red: #e74c3c;
            --color-green: #2ecc71;
            --color-blue: #3498db;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at center, #111 0%, #000 100%);
            margin: 0; padding: 20px; color: var(--text-main); min-height: 100vh; overflow-x: hidden;
        }

        .container { max-width: 800px; margin: 0 auto; position: relative; z-index: 10; }

        .header-card {
            background: var(--card-bg); border-radius: 12px; padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); margin-bottom: 20px;
            display: flex; justify-content: space-between; align-items: center;
            border-top: 4px solid #8e44ad; border-bottom: 1px solid var(--border-color);
        }

        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; align-items: center; }

        .card {
            background: var(--card-bg); border-radius: 12px; padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); margin-bottom: 25px;
            text-align: center; border: 1px solid var(--border-color);
        }

        .btn { display: inline-block; padding: 8px 15px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; transition: all 0.2s; }
        .btn-outline { border: 2px solid #555; color: #ccc; background: rgba(0,0,0,0.3); }

        .btn-spin {
            background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; font-size: 20px;
            padding: 15px 50px; box-shadow: 0 4px 15px rgba(192, 57, 43, 0.5);
            border-radius: 50px; margin-top: 15px; text-shadow: 1px 1px 2px #000;
        }
        
        .btn-push { background: linear-gradient(135deg, #8e44ad, #2980b9); }

        .pachi-display {
            background: #000; color: white; border-radius: 10px; padding: 20px;
            margin-bottom: 20px; border: 4px solid #222; height: 350px;
            display: flex; flex-direction: column; justify-content: space-between;
            position: relative; overflow: hidden;
        }

        /* 通常時の高確帯 */
        .high-prob-banner { padding: 5px; font-weight: bold; font-size: 14px; text-align: center; margin-bottom: 5px; border-radius: 4px; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }

        /* ST中の高確ランプ */
        .lamp-container { display: flex; justify-content: center; gap: 30px; margin-bottom: 10px; }
        .lamp { width: 40px; height: 40px; border-radius: 50%; border: 3px solid #333; background: #111; opacity: 0.3; transition: all 0.3s; }
        .lamp.red.on { background: var(--color-red); opacity: 1; box-shadow: 0 0 20px var(--color-red); border-color: #fff; }
        .lamp.green.on { background: var(--color-green); opacity: 1; box-shadow: 0 0 20px var(--color-green); border-color: #fff; }
        .lamp.blue.on { background: var(--color-blue); opacity: 1; box-shadow: 0 0 20px var(--color-blue); border-color: #fff; }
        
        /* 超高確の点滅アニメーション */
        @keyframes flash { 0%, 100% { opacity: 1; transform: scale(1.1); } 50% { opacity: 0.5; transform: scale(1); } }
        .lamp.super { animation: flash 0.5s infinite alternate; border-color: #f1c40f; }

        /* 通常時のポイントメーター */
        .meter-container { display: flex; justify-content: space-between; gap: 10px; width: 100%; margin-top: 10px; }
        .meter-box { flex: 1; background: #111; border: 1px solid #333; border-radius: 6px; padding: 8px; text-align: center; position: relative;}
        .meter-title { font-size: 12px; margin-bottom: 5px; font-weight: bold; }
        .meter-bar-bg { width: 100%; height: 8px; background: #222; border-radius: 4px; overflow: hidden; }
        .meter-bar { height: 100%; border-radius: 4px; transition: width 0.3s; }
        
        .color-red { color: var(--color-red); } .bg-red { background: var(--color-red); }
        .color-green { color: var(--color-green); } .bg-green { background: var(--color-green); }
        .color-blue { color: var(--color-blue); } .bg-blue { background: var(--color-blue); }
        .color-gold { color: #f1c40f; text-shadow: 0 0 10px rgba(241,196,15,0.5); }

        .role-text { font-size: 26px; font-weight: bold; margin: 15px 0; z-index: 5;}
        .info-bar { background: #111; border-radius: 6px; padding: 10px; display: flex; justify-content: space-between; border: 1px solid #333; font-size: 14px; z-index: 5;}

        /* ★ 煙吸収エフェクト（全画面） ★ */
        #smoke-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; pointer-events: none; z-index: 100; opacity: 0; }
        .smoke-red { animation: absorbSmokeRed 0.8s cubic-bezier(0.1, 0.8, 0.3, 1) forwards; }
        .smoke-green { animation: absorbSmokeGreen 0.8s cubic-bezier(0.1, 0.8, 0.3, 1) forwards; }
        .smoke-blue { animation: absorbSmokeBlue 0.8s cubic-bezier(0.1, 0.8, 0.3, 1) forwards; }
        .smoke-all { animation: absorbSmokeAll 1s cubic-bezier(0.1, 0.8, 0.3, 1) forwards; }

        @keyframes absorbSmokeRed {
            0% { background: radial-gradient(circle at center, transparent 30%, rgba(231,76,60,0.8) 100%); opacity: 0; transform: scale(1.5); }
            40% { opacity: 1; }
            100% { opacity: 0; background: radial-gradient(circle at center, rgba(231,76,60,1) 0%, transparent 10%); transform: scale(0.1); }
        }
        @keyframes absorbSmokeGreen {
            0% { background: radial-gradient(circle at center, transparent 30%, rgba(46,204,113,0.8) 100%); opacity: 0; transform: scale(1.5); }
            40% { opacity: 1; }
            100% { opacity: 0; background: radial-gradient(circle at center, rgba(46,204,113,1) 0%, transparent 10%); transform: scale(0.1); }
        }
        @keyframes absorbSmokeBlue {
            0% { background: radial-gradient(circle at center, transparent 30%, rgba(52,152,219,0.8) 100%); opacity: 0; transform: scale(1.5); }
            40% { opacity: 1; }
            100% { opacity: 0; background: radial-gradient(circle at center, rgba(52,152,219,1) 0%, transparent 10%); transform: scale(0.1); }
        }
        @keyframes absorbSmokeAll {
            0% { background: conic-gradient(from 0deg at 50% 50%, rgba(231,76,60,0.8), rgba(46,204,113,0.8), rgba(52,152,219,0.8), rgba(231,76,60,0.8)); opacity: 0; transform: scale(2); }
            50% { opacity: 1; }
            100% { opacity: 0; transform: scale(0); }
        }
    </style>
</head>
<body>
    <div id="smoke-overlay"></div>

    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0;"><span style="color:#8e44ad;">スロット[Fortress]</span></h2>
                <div style="font-size:14px; margin-top:5px; color:#aaa;">《<?= $set_trophy ?>》 <span class="<?= $name_span ?>"><?= $mcid ?></span></div>
            </div>
            <div class="user-status">
                <div>N: <span style="color:#f1c40f;"><?= number_format($never) ?></span></div>
                <a href="../mypage.php" class="btn btn-outline">ロビーへ</a>
            </div>
        </div>

        <div class="card">
            <div class="pachi-display">
                
                <div>
                    <?php if($situation == 0): ?>
                        <div class="color-text-main" style="font-size:22px; font-weight:bold;">通常時</div>
                        
                        <?php if($lamp_red > 0): ?><div class="high-prob-banner bg-red color-text-main">朱玉 高確中 (残り <?= $lamp_red ?>G)</div><?php endif; ?>
                        <?php if($lamp_green > 0): ?><div class="high-prob-banner bg-green color-text-main">翠玉 高確中 (残り <?= $lamp_green ?>G)</div><?php endif; ?>
                        <?php if($lamp_blue > 0): ?><div class="high-prob-banner bg-blue color-text-main">蒼玉 高確中 (残り <?= $lamp_blue ?>G)</div><?php endif; ?>
                        
                        <div class="meter-container">
                            <div class="meter-box">
                                <div class="meter-title color-red">朱玉 pt</div>
                                <div class="meter-bar-bg"><div class="meter-bar bg-red" style="width: <?= min(100, $pt_red) ?>%;"></div></div>
                                <div style="font-size:12px; margin-top:3px;"><?= $pt_red ?></div>
                            </div>
                            <div class="meter-box">
                                <div class="meter-title color-green">翠玉 pt</div>
                                <div class="meter-bar-bg"><div class="meter-bar bg-green" style="width: <?= min(100, $pt_green) ?>%;"></div></div>
                                <div style="font-size:12px; margin-top:3px;"><?= $pt_green ?></div>
                            </div>
                            <div class="meter-box">
                                <div class="meter-title color-blue">蒼玉 pt</div>
                                <div class="meter-bar-bg"><div class="meter-bar bg-blue" style="width: <?= min(100, $pt_blue) ?>%;"></div></div>
                                <div style="font-size:12px; margin-top:3px;"><?= $pt_blue ?></div>
                            </div>
                        </div>

                    <?php elseif($situation >= 1 && $situation <= 3): ?>
                        <div style="font-size:22px; font-weight:bold;" class="<?= ($situation==1)?'color-red':(($situation==2)?'color-green':'color-blue') ?>">
                            <?= ($situation==1)?'朱玉CZ':(($situation==2)?'翠玉CZ':'蒼玉CZ') ?> 警戒モード
                        </div>
                        <div style="font-size:18px; margin-top:10px;">残り: <?= $count ?> G</div>
                        
                        <?php if($situation == 1): ?>
                            <div style="font-size:20px; font-weight:bold; color:#f1c40f; margin-top:5px;">現在 Lv.<?= $cz_state ?></div>
                        <?php elseif($situation == 2): ?>
                            <div style="font-size:20px; font-weight:bold; color:#e74c3c; margin-top:5px;">
                                ライフ: <?= str_repeat('❤️', max(0, $cz_state)) ?><?= str_repeat('🖤', max(0, 3 - $cz_state)) ?>
                            </div>
                        <?php endif; ?>

                    <?php elseif($situation == 4 || $situation == 7): ?>
                        <div class="lamp-container">
                            <div class="lamp red <?= ($lamp_red >= 1) ? 'on' : '' ?> <?= ($lamp_red == 2) ? 'super' : '' ?>"></div>
                            <div class="lamp green <?= ($lamp_green >= 1) ? 'on' : '' ?> <?= ($lamp_green == 2) ? 'super' : '' ?>"></div>
                            <div class="lamp blue <?= ($lamp_blue >= 1) ? 'on' : '' ?> <?= ($lamp_blue == 2) ? 'super' : '' ?>"></div>
                        </div>
                        <div class="color-gold" style="font-size:24px; font-weight:bold; letter-spacing:2px;">鋼 鉄 決 戦</div>
                        <div style="font-size:18px; margin-top:5px;">残り: <?= $count ?> G</div>

                    <?php elseif($situation == 5): ?>
                        <div class="color-gold" style="font-size:24px; font-weight:bold;">フォートレスアタック</div>
                        <div style="font-size:18px; margin-top:5px;">残り: <?= $attack_g ?> G</div>
                    <?php endif; ?>
                </div>

                <div class="role-text">
                    <?php
                    if ($situation == 7) {
                        echo "<span style='color:#f39c12; font-size:32px; animation:flash 1s infinite;'>発展... ジャッジメント！</span>";
                    } else if ($role == "None") {
                        echo "<span style='color:#555;'>-</span>";
                    } else if ($role == "Replay") {
                        echo "<span style='color:#3498db;'>リプレイ</span>";
                    } else if ($role == "Bell") {
                        echo "<span style='color:#f1c40f;'>ベル</span>";
                    } else if ($role == "Red") {
                        echo "<span class='color-red' style='font-size:30px;'>朱玉 チャンス！</span>";
                    } else if ($role == "Green") {
                        echo "<span class='color-green' style='font-size:30px;'>翠玉 チャンス！</span>";
                    } else if ($role == "Blue") {
                        echo "<span class='color-blue' style='font-size:30px;'>蒼玉 チャンス！</span>";
                    } else if (in_array($role, ['RedBlue', 'RedGreen', 'BlueGreen'])) {
                        echo "<span class='color-gold' style='font-size:30px;'>複合チャンス目！！</span>";
                    } else if ($role == "AllStar") {
                        echo "<span class='color-gold' style='font-size:34px; text-shadow:0 0 20px #f00;'>オールスター目降臨!!</span>";
                    } else if ($role == "Bonus") {
                        echo "<span class='color-gold' style='font-size:30px;'>BONUS +".number_format($bonus_get)." N</span>";
                    } else {
                        echo "<span class='color-gold'>激 ア ツ ！！</span>";
                    }
                    ?>
                </div>

                <div class="info-bar">
                    <div style="color: #aaa;">状態: <?= ($situation == 0) ? '通常' : '<span class="color-gold">チャンス</span>' ?></div>
                    <?php if($get > 0): ?>
                        <div class="color-gold">累計獲得: <?= number_format($get) ?> N</div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($situation == 7): ?>
                <p style="color: #3498db; font-weight: bold; margin: 0;">運命の当落ジャッジ (0 N)</p>
                <form action="play.php" method="POST" style="margin:0;">
                    <button id="playBtn" type="submit" class="btn btn-spin btn-push">気合いを入れて PUSH</button>
                </form>
            <?php else: ?>
                <p style="color: #888; font-weight: bold; margin: 0;">1回 <?= number_format($consume_n) ?> N</p>
                <form action="play.php" method="POST" style="margin:0;">
                    <button id="playBtn" type="submit" class="btn btn-spin">PLAY</button>
                </form>
            <?php endif; ?>
            
            <input type="hidden" id="lastRole" value="<?= $role ?>">
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const role = document.getElementById('lastRole').value;
            const smoke = document.getElementById('smoke-overlay');

            if (role === 'Red' || role === 'RedBlue' || role === 'RedGreen') {
                smoke.classList.add('smoke-red');
            } else if (role === 'Green' || role === 'BlueGreen') {
                smoke.classList.add('smoke-green');
            } else if (role === 'Blue') {
                smoke.classList.add('smoke-blue');
            } else if (role === 'AllStar') {
                smoke.classList.add('smoke-all');
            }

            // ボタン連打防止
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