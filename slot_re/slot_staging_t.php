<?php
session_start();
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

$mcid = $_SESSION['login_mcid'];

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB Error');
}

try {
    $pdo->beginTransaction();

    $stmt_slot = $pdo->prepare("SELECT * FROM t_slot_t WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();

    if (!$slot) {
        header('Location: slot_top_t.php');
        exit();
    }

    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $hit = (int)$slot['hit'];
    $staging = (int)$slot['staging'];

    $new_situation = $situation;
    $new_hit = $hit;
    $new_count = $count;
    $award_trophy = false;

    if ($hit == 1) { 
        $result_list = ['RB' => 79, 'BB/W' => 40, 'BB/B' => 40, 'BB/R' => 40, 'BB/V' => 1];
        $result_number = random_int(1, array_sum($result_list));
        $total_weight = 0;
        $bonus = 'RB';
        foreach ($result_list as $name => $weight) {
            $total_weight += $weight;
            if ($result_number <= $total_weight) {
                $bonus = $name; break;
            }
        }
        if ($bonus == 'RB') $new_situation = 4;
        else if ($bonus == 'BB/W') $new_situation = 5;
        else if ($bonus == 'BB/B') $new_situation = 6;
        else if ($bonus == 'BB/R') $new_situation = 7;
        else if ($bonus == 'BB/V') { $new_situation = 8; $award_trophy = true; }
        $new_hit = 0;
        $new_count = 0;
    } else if ($hit == 2) { 
        $new_situation = 3; $new_hit = 0; $new_count = 0;
    } else if ($hit == 3) { 
        $new_situation = 8; $new_hit = 0; $new_count = 0; $award_trophy = true;
    } else if ($hit == 4) { 
        $new_hit = 0; $new_count = $count - 10;
    }

    if ($hit >= 1) {
        $sql_update = "UPDATE t_slot_t SET situation = :situation, hit = :hit, count = :count WHERE mcid = :mcid";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([':situation' => $new_situation, ':hit' => $new_hit, ':count' => $new_count, ':mcid' => $mcid]);
        if ($award_trophy) {
            $pdo->prepare("UPDATE t_trophy SET trophy_500004 = 2 WHERE mcid = :mcid AND trophy_500004 = 0")->execute([':mcid' => $mcid]);
        }
    }

    sessionUpdate($mcid, $pdo);
    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die('Error');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="../css/style.css">
    <title>演出 - Webカジノ</title>
    <style>
        <?php
        if ($staging == 1) echo "body { background-color: #ffffff; }";
        if ($staging == 2) echo "body { background-color: #5555ff; }";
        if ($staging == 3) echo "body { background-color: #55ff55; }";
        if ($staging == 4) echo "body { background-color: #ff5555; }";
        if ($staging == 5) echo "body { background: linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%; height: 100vh; animation: 5s rainbow_bg linear infinite; } @keyframes rainbow_bg { 100% { background-position: 200%; } }";
        ?>
        body { margin: 0; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; font-family: sans-serif; }
        
        .instruction { font-size: min(6vw, 24px); font-weight: bold; margin-bottom: min(8vw, 40px); text-shadow: 0 2px 4px rgba(0,0,0,0.3); text-align: center; width: 90%; }
        
        .arcade-btn { font-size: min(8vw, 32px); font-weight: bold; width: min(45vw, 150px); height: min(45vw, 150px); border-radius: 50%; border: none; cursor: pointer; transition: all 0.1s; position: relative; display: flex; justify-content: center; align-items: center; flex-shrink: 0; outline: none; }
        .arcade-btn:active, .arcade-btn.pressed { transform: translateY(min(3vw, 15px)); box-shadow: 0 2px 0 #222 !important; }
        
        .btn-black { background: #333; color: #fff; box-shadow: 0 min(3vw, 15px) 0 #111; border: 2px solid #555; }
        .btn-red { background: #e74c3c; color: #fff; box-shadow: 0 min(3vw, 15px) 0 #c0392b; border: 2px solid #ff7979; }
        .btn-rainbow { background: linear-gradient(45deg, #ff0000, #ffff00, #00ff00, #0000ff, #ff0000); background-size: 400%; animation: rb-btn 2s linear infinite; color: #fff; box-shadow: 0 min(3vw, 15px) 0 #333; border: 4px solid #fff; }
        @keyframes rb-btn { 0% { background-position: 0% 50%; } 100% { background-position: 100% 50%; } }
        
        /* ★修正：テキストが絶対に画面中心からズレないように修正 */
        .result-text { 
            position: absolute; 
            top: 50%; 
            left: 50%; /* ★追加：これがないと左にズレます */
            transform: translate(-50%, -50%) scale(0); 
            width: 100vw; /* ★追加：画面の横幅を基準にして完璧に中央揃えする */
            box-sizing: border-box; 
            padding: 0 20px;
            font-size: min(18vw, 80px);
            font-weight: 900; 
            opacity: 0; 
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            pointer-events: none; 
            text-shadow: 3px 3px 0 #000; 
            text-align: center; 
            line-height: 1.2; 
            white-space: normal; /* ★変更：強制的な一行化をやめ、必要な時は改行させる */
            word-break: keep-all;
            overflow-wrap: break-word;
        }
        .result-text.show { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        
        .win-text { color: #f1c40f; font-size: min(18vw, 80px) !important; }
        .lose-text { color: #7f8c8d; font-size: min(18vw, 80px) !important; }
        
        @keyframes shake { 0%, 100% { transform: translate(0,0); } 10%, 30%, 50%, 70%, 90% { transform: translate(-5px,-5px); } 20%, 40%, 60%, 80% { transform: translate(5px,5px); } }
        .shake-screen { animation: shake 0.4s; }
        .hidden { display: none !important; }
        
        .btn-container { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; }
    </style>
</head>
<body id="body">
    <div id="resultMessage" class="result-text"></div>
    <div class="btn-container" id="btnContainer">
        <?php
        if ($hit == 0) {
            $r = (random_int(1, 100) <= 10) ? 1 : 0;
            $msg = ($r == 0) ? "style='color:#000;'" : "style='color:#ff0000;'";
            $cls = ($r == 0) ? "btn-black" : "btn-red";
            echo "<div class='instruction' $msg>気合いを入れて押せ！</div>";
            echo "<button id='LostBtn' class='arcade-btn $cls'>PUSH</button>";
        } else {
            $res_list = ['0' => 60, '1' => 35, '2' => 5];
            $r_num = random_int(1, array_sum($res_list));
            $tw = 0; $res = '0';
            foreach ($res_list as $n => $w) { $tw += $w; if ($r_num <= $tw) { $res = $n; break; } }
            if ($res == '0') {
                echo "<div class='instruction' style='color:#000;'>気合いを入れて押せ！</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-black'>PUSH</button>";
            } else if ($res == '1') {
                echo "<div class='instruction' style='color:#ff0000;'>気合いを入れて押せ！</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-red'>PUSH</button>";
            } else {
                echo "<div class='instruction rainbow_font'>ボーナス確定！？</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-rainbow'>PUSH</button>";
            }
        }
        ?>
        <input type="hidden" id="url" value="slot_top_t.php">
    </div>

    <audio id="snd_stop" src="../sounds/stop.mp3" preload="auto"></audio>
    <audio id="snd_revive" src="../sounds/revive.mp3" preload="auto"></audio>
    <audio id="snd_win" src="../sounds/win.mp3" preload="auto"></audio>

    <script>
        const url = document.getElementById('url').value;
        const body = document.getElementById('body');
        const btnContainer = document.getElementById('btnContainer');
        const msg = document.getElementById('resultMessage');
        const LostBtn = document.getElementById('LostBtn');
        const HitBtn = document.getElementById('HitBtn');
        const sndStop = document.getElementById('snd_stop');
        const sndRevive = document.getElementById('snd_revive');
        const sndWin = document.getElementById('snd_win');

        // 音声再生ラッパー
        const playSound = (audio) => {
            if (audio) { audio.currentTime = 0; audio.play().catch(e => console.log("Sound error", e)); }
        };

        if (LostBtn) {
            LostBtn.addEventListener('click', () => {
                LostBtn.classList.add('pressed');
                playSound(sndStop); // 停止音
                setTimeout(() => {
                    btnContainer.classList.add('hidden');
                    msg.innerHTML = "ハズレ...";
                    msg.className = 'result-text lose-text show';
                    setTimeout(() => { window.location.href = url; }, 1500);
                }, 200);
            });
        }

        if (HitBtn) {
            HitBtn.addEventListener('click', () => {
                HitBtn.classList.add('pressed');
                playSound(sndStop); // 停止音
                const isResurrection = (Math.random() < 0.15);

                if (isResurrection) {
                    setTimeout(() => {
                        btnContainer.classList.add('hidden');
                        msg.innerHTML = "ハズレ...";
                        msg.className = 'result-text lose-text show';
                        setTimeout(() => {
                            playSound(sndRevive); // 復活音！
                            body.classList.add('shake-screen');
                            msg.innerHTML = "まだまだぁ！！";
                            msg.style.color = "#ff00ff";
                            // フォントサイズもレスポンシブに調整
                            msg.style.fontSize = "min(12vw, 50px)";
                            setTimeout(() => {
                                playSound(sndWin); // ファンファーレ
                                msg.innerHTML = "WIN!!";
                                msg.style.fontSize = ""; // WIN表示時はデフォルトサイズに戻す
                                msg.className = 'result-text win-text show';
                                body.style.background = "linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%";
                                body.style.animation = "5s rainbow_bg linear infinite";
                                setTimeout(() => { window.location.href = url; }, 3000);
                            }, 1500);
                        }, 3000);
                    }, 400);
                } else {
                    body.classList.add('shake-screen');
                    setTimeout(() => {
                        playSound(sndWin); // ファンファーレ
                        btnContainer.classList.add('hidden');
                        msg.innerHTML = "WIN!!";
                        msg.className = 'result-text win-text show';
                        body.style.background = "linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%";
                        body.style.animation = "5s rainbow_bg linear infinite";
                        setTimeout(() => { window.location.href = url; }, 3000);
                    }, 400);
                }
            });
        }
    </script>
</body>
</html>