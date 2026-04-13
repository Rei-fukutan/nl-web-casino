<?php
session_start();
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors', 1);

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

$mcid = $_SESSION['login_mcid'];
$current_session = session_id();

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB Error');
}

try {
    $pdo->beginTransaction();

    $stmt_slot = $pdo->prepare("SELECT * FROM t_curse_t WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();

    if (!$slot) {
        header('Location: slot_top_t.php');
        exit();
    }

    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $art = (int)$slot['art'];
    $hit = (int)$slot['hit'];
    $staging = (int)$slot['staging'];

    $original_hit = $hit; 
    $is_addon = false;
    $is_heaven = false;

    // --- 2. 状態の確定処理 ---
    if ($hit >= 1) {
        $sql_update = "";
        $params = [];
        $update_trophy = false;

        if ($hit == 1) { // ボーナス振り分け
            $r = random_int(1, 10);
            if ($r <= 4) $new_situation = 1;
            elseif ($r <= 9) $new_situation = 2;
            else $new_situation = 3;
            
            $sql_update = "UPDATE t_curse_t SET situation = :sit, hit = 0, count = 0 WHERE mcid = :mcid";
            $params = [':sit' => $new_situation, ':mcid' => $mcid];
        }
        else if ($hit == 2) { // ART突入 or 上乗せ
            if ($art >= 1 || ($situation >= 1 && $situation <= 3)) {
                $sql_update = "UPDATE t_curse_t SET art = art + 200, hit = 0 WHERE mcid = :mcid";
                $params = [':mcid' => $mcid];
                $is_addon = true;
            } else {
                $sql_update = "UPDATE t_curse_t SET situation = 6, hit = 0, count = 0, art_count = 0, art = 200, get = 0 WHERE mcid = :mcid";
                $params = [':mcid' => $mcid];
            }
        }
        else if ($hit == 3) { // Void Zone突入
            $sql_update = "UPDATE t_curse_t SET situation = 9, hit = 0, count = 0 WHERE mcid = :mcid";
            $params = [':mcid' => $mcid];
        }
        else if ($hit == 4) { // Heaven Zone突入
            $sql_update = "UPDATE t_curse_t SET situation = 10, hit = 0, count = 0 WHERE mcid = :mcid";
            $params = [':mcid' => $mcid];
            $update_trophy = true;
            $is_heaven = true;
        }
        else if ($hit == 5) { // 通常の上乗せ
            $sql_update = "UPDATE t_curse_t SET hit = 0 WHERE mcid = :mcid";
            $params = [':mcid' => $mcid];
            $is_addon = true;
        }
        else if ($hit == 6) { // Heaven 継続
            $sql_update = "UPDATE t_curse_t SET situation = 10, hit = 0, count = 0 WHERE mcid = :mcid";
            $params = [':mcid' => $mcid];
            $is_addon = true;
        }

        if ($sql_update !== "") {
            $stmt = $pdo->prepare($sql_update);
            $stmt->execute($params);
        }

        if ($update_trophy) {
            $stmt_t = $pdo->prepare("SELECT trophy_500005 FROM t_trophy WHERE mcid = :mcid");
            $stmt_t->execute([':mcid' => $mcid]);
            $t_row = $stmt_t->fetch();
            if ($t_row && $t_row['trophy_500005'] == 0) {
                $pdo->prepare("UPDATE t_trophy SET trophy_500005 = 2 WHERE mcid = :mcid")->execute([':mcid' => $mcid]);
            }
        }
    }

    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="../css/style.css">
    <title>Curse - 演出</title>
    <style>
        <?php
        if ($staging == 1) echo "body { background-color: #ffffff; }";
        if ($staging == 2) echo "body { background-color: #5555ff; }";
        if ($staging == 3) echo "body { background-color: #55ff55; }";
        if ($staging == 4) echo "body { background-color: #ff5555; }";
        if ($staging == 5) echo "body { background: linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%; height: 100vh; animation: 5s rainbow_bg linear infinite; } @keyframes rainbow_bg { 100% { background-position: 200%; } }";
        ?>
        body { margin: 0; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; font-family: 'Helvetica Neue', sans-serif; transition: background 0.3s; }
        
        .instruction { font-size: min(6vw, 26px); font-weight: bold; margin-bottom: min(8vw, 40px); text-shadow: 0 2px 10px rgba(0,0,0,0.8); letter-spacing: 2px; text-align: center; width: 90%; }
        
        .arcade-btn { font-size: min(8vw, 32px); font-weight: 900; width: min(45vw, 160px); height: min(45vw, 160px); border-radius: 50%; border: none; cursor: pointer; transition: all 0.1s; position: relative; display: flex; justify-content: center; align-items: center; outline: none; flex-shrink: 0; }
        .arcade-btn:active, .arcade-btn.pressed { transform: translateY(min(3vw, 15px)); box-shadow: 0 2px 0 #111 !important; }
        
        .btn-black { background: radial-gradient(circle, #444, #111); color: #fff; box-shadow: 0 min(3vw, 15px) 0 #000; border: 2px solid #555; }
        .btn-red { background: radial-gradient(circle, #e74c3c, #900); color: #fff; box-shadow: 0 min(3vw, 15px) 0 #600; border: 2px solid #ff7979; text-shadow: 0 0 10px rgba(255,255,255,0.5); }
        .btn-rainbow { background: linear-gradient(45deg, #ff0000, #ffff00, #00ff00, #0000ff, #ff0000); background-size: 400%; animation: rb-btn 2s linear infinite; color: #fff; box-shadow: 0 min(3vw, 15px) 0 #333; border: 4px solid #fff; text-shadow: 0 0 10px #000; }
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
            font-size: min(15vw, 70px);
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
        
        .win-text { color: #e74c3c; text-shadow: 0 0 30px #c0392b, 4px 4px 0 #000; font-size: min(15vw, 70px) !important; }
        .addon-text { color: #f1c40f; text-shadow: 0 0 30px #e67e22, 4px 4px 0 #000; font-size: min(12vw, 60px) !important; }
        .heaven-text { color: #ffffff; text-shadow: 0 0 20px #f1c40f, 0 0 40px #f39c12, 0 0 60px #e74c3c; font-size: min(9vw, 55px) !important; }
        .lose-text { color: #555; text-shadow: 0 0 10px #000; font-size: min(12vw, 60px) !important; }
        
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
        if ($original_hit == 0) {
            $r = (random_int(1, 100) <= 10) ? 1 : 0;
            $msg = ($r == 0) ? "style='color:#aaa;'" : "style='color:#e74c3c;'";
            $cls = ($r == 0) ? "btn-black" : "btn-red";
            echo "<div class='instruction' $msg>運命を託して押せ！</div>";
            echo "<button id='LostBtn' class='arcade-btn $cls'>PUSH</button>";
        } else {
            $res_list = ['0' => 40, '1' => 45, '2' => 15];
            $r_num = random_int(1, array_sum($res_list));
            $tw = 0; $res = '0';
            foreach ($res_list as $n => $w) { $tw += $w; if ($r_num <= $tw) { $res = $n; break; } }
            
            if ($res == '0') {
                echo "<div class='instruction' style='color:#ccc;'>運命を託して押せ！</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-black'>PUSH</button>";
            } else if ($res == '1') {
                echo "<div class='instruction' style='color:#e74c3c;'>運命を託して押せ！</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-red'>PUSH</button>";
            } else {
                echo "<div class='instruction' style='color:#fff; text-shadow:0 0 15px #f0f;'>確定！？</div>";
                echo "<button id='HitBtn' class='arcade-btn btn-rainbow'>PUSH</button>";
            }
        }
        ?>
        <input type="hidden" id="url" value="slot_top_t.php">
    </div>

    <audio id="snd_stop" src="../sounds/stop.mp3" preload="auto"></audio>
    <audio id="snd_revive" src="../sounds/revive.mp3" preload="auto"></audio>
    <audio id="snd_win" src="../sounds/win.mp3" preload="auto"></audio>
    <audio id="snd_heaven" src="../sounds/heaven.mp3" preload="auto"></audio>

    <script>
        const url = document.getElementById('url').value;
        const body = document.getElementById('body');
        const btnContainer = document.getElementById('btnContainer');
        const msg = document.getElementById('resultMessage');
        const LostBtn = document.getElementById('LostBtn');
        const HitBtn = document.getElementById('HitBtn');
        
        const playSound = (id) => {
            const el = document.getElementById(id);
            if (el) { el.currentTime = 0; el.play().catch(e => console.log("Sound disabled")); }
        };

        const isAddon = <?php echo $is_addon ? 'true' : 'false'; ?>;
        const isHeaven = <?php echo $is_heaven ? 'true' : 'false'; ?>; 

        if (LostBtn) {
            LostBtn.addEventListener('click', () => {
                LostBtn.classList.add('pressed');
                playSound('snd_stop');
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
                playSound('snd_stop');
                
                if (isAddon) {
                    body.classList.add('shake-screen');
                    setTimeout(() => {
                        playSound('snd_win');
                        btnContainer.classList.add('hidden');
                        msg.innerHTML = "<span style='font-size:min(9vw, 36px); color:#fff; text-shadow:none;'>Curse RUSH</span><br>上 乗 せ !!";
                        msg.className = 'result-text addon-text show';
                        body.style.background = "radial-gradient(circle, #8e44ad 0%, #000 100%)";
                        setTimeout(() => { window.location.href = url; }, 2500);
                    }, 300);
                } 
                else if (isHeaven) {
                    body.classList.add('shake-screen');
                    setTimeout(() => {
                        playSound('snd_heaven'); 
                        btnContainer.classList.add('hidden');
                        msg.innerHTML = "<span style='font-size:min(8vw, 32px); color:#fff; text-shadow:none;'>神域到達</span><br>Heaven Zone";
                        msg.className = 'result-text heaven-text show';
                        body.style.background = "radial-gradient(circle, #f1c40f 0%, #d35400 100%)";
                        setTimeout(() => { window.location.href = url; }, 10000); 
                    }, 300);
                } 
                else {
                    const isResurrection = (Math.random() < 0.15);

                    if (isResurrection) {
                        setTimeout(() => {
                            btnContainer.classList.add('hidden');
                            msg.innerHTML = "ハズレ...";
                            msg.className = 'result-text lose-text show';
                            setTimeout(() => {
                                playSound('snd_revive');
                                body.classList.add('shake-screen');
                                msg.innerHTML = "まだ呪いは終わらない...!";
                                msg.style.color = "#9b59b6";
                                msg.style.fontSize = "min(8vw, 45px)"; 
                                setTimeout(() => {
                                    playSound('snd_win');
                                    msg.innerHTML = "WIN!!";
                                    msg.style.fontSize = ""; 
                                    msg.className = 'result-text win-text show';
                                    body.style.background = "linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%";
                                    body.style.animation = "5s rainbow_bg linear infinite";
                                    setTimeout(() => { window.location.href = url; }, 3000);
                                }, 1800);
                            }, 3000);
                        }, 400);
                    } else {
                        body.classList.add('shake-screen');
                        setTimeout(() => {
                            playSound('snd_win');
                            btnContainer.classList.add('hidden');
                            msg.innerHTML = "WIN!!";
                            msg.className = 'result-text win-text show';
                            body.style.background = "linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%";
                            body.style.animation = "5s rainbow_bg linear infinite";
                            setTimeout(() => { window.location.href = url; }, 3000);
                        }, 400);
                    }
                }
            });
        }
    </script>
</body>
</html>