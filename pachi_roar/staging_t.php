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

    $stmt_pachi = $pdo->prepare("SELECT * FROM t_roar_t WHERE mcid = :mcid");
    $stmt_pachi->execute([':mcid' => $mcid]);
    $pachi = $stmt_pachi->fetch();

    if (!$pachi) {
        header('Location: roar_top_t.php');
        exit();
    }

    $situation = (int)$pachi['situation'];
    $hit = (int)$pachi['hit'];
    $staging = (int)$pachi['staging'];

    // 演出フラグが何もない場合はトップへ戻す
    if ($staging == 0 && $hit == 0) {
        $pdo->rollBack();
        header('Location: roar_top_t.php');
        exit();
    }

    $is_hit = false;
    $is_rush = false;

    // --- 2. 演出状態の確定とDB更新 ---
    $sql_update = "";
    $params = [];

    if ($hit == 1) { // 通常大当り
        $is_hit = true;
        $sql_update = "UPDATE t_roar_t SET hit = 0, staging = 0, situation = 2, count = 0 WHERE mcid = :mcid";
        $params = [':mcid' => $mcid];
    } else if ($hit == 3) { // ST中の大当り
        $is_hit = true;
        $sql_update = "UPDATE t_roar_t SET hit = 0, staging = 0, situation = 4, count = 0 WHERE mcid = :mcid";
        $params = [':mcid' => $mcid];
    } else if ($hit == 2) { // RUSH突入ジャッジ成功
        $is_rush = true;
        $sql_update = "UPDATE t_roar_t SET hit = 0, staging = 0, situation = 4, count = 0 WHERE mcid = :mcid";
        $params = [':mcid' => $mcid];
    } else {
        // 完全なハズレ
        $sql_update = "UPDATE t_roar_t SET staging = 0 WHERE mcid = :mcid";
        $params = [':mcid' => $mcid];
    }

    if ($sql_update !== "") {
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute($params);
    }

    $pdo->commit();

    // --- ボタンの色の抽選 ---
    $btn_type = 0; // 0:黒, 1:赤, 2:虹
    if ($hit == 0) {
        $btn_list = ['0' => 90, '1' => 10]; 
    } else {
        $btn_list = ['0' => 50, '1' => 40, '2' => 10]; 
    }
    $r_num = random_int(1, array_sum($btn_list));
    $tw = 0;
    foreach ($btn_list as $n => $w) {
        $tw += $w;
        if ($r_num <= $tw) { $btn_type = (int)$n; break; }
    }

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
    <title>Roar - 演出</title>
    <style>
        /* 背景色 */
        <?php
        if($staging == 0) { echo "body{ background-color: #ffffff; }"; }
        if($staging == 1) { echo "body{ background-color: #5555ff; }"; }
        if($staging == 2) { echo "body{ background-color: #55ff55; }"; }
        if($staging == 3) { echo "body{ background-color: #ff55ff; }"; }
        if($staging == 4) { echo "body{ background-color: #ff5555; }"; }
        if($staging == 5) { echo "body{ background : linear-gradient(90deg, #a38131 0%, #e7c76d 33%, #ffe6c5 62%, #e3c05d 83%, #9d874e 100%); }"; }
        ?>
        
        body { margin: 0; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; font-family: 'Helvetica Neue', sans-serif; transition: background 0.3s; position: relative; }
        
        .instruction { font-size: min(6vw, 26px); font-weight: bold; margin-bottom: min(8vw, 40px); text-shadow: 0 2px 10px rgba(0,0,0,0.8); letter-spacing: 2px; text-align: center; width: 90%; z-index: 10; position: relative; }
        
        .arcade-btn { font-size: min(8vw, 32px); font-weight: 900; width: min(45vw, 160px); height: min(45vw, 160px); border-radius: 50%; border: none; cursor: pointer; transition: all 0.1s; position: relative; display: flex; justify-content: center; align-items: center; outline: none; flex-shrink: 0; z-index: 10;}
        .arcade-btn:active, .arcade-btn.pressed { transform: translateY(min(3vw, 15px)); box-shadow: 0 2px 0 #111 !important; }
        
        /* ボタンカラー */
        .btn-black { background: radial-gradient(circle, #444, #111); color: #fff; box-shadow: 0 min(3vw, 15px) 0 #000; border: 2px solid #555; }
        .btn-red { background: radial-gradient(circle, #e74c3c, #900); color: #fff; box-shadow: 0 min(3vw, 15px) 0 #600; border: 2px solid #ff7979; text-shadow: 0 0 10px rgba(255,255,255,0.5); }
        .btn-rainbow { background: linear-gradient(45deg, #ff0000, #ffff00, #00ff00, #0000ff, #ff0000); background-size: 400%; animation: rb-btn 2s linear infinite; color: #fff; box-shadow: 0 min(3vw, 15px) 0 #333; border: 4px solid #fff; text-shadow: 0 0 10px #000; }
        @keyframes rb-btn { 0% { background-position: 0% 50%; } 100% { background-position: 100% 50%; } }
        
        /* =========================================
           カットインエフェクト（復活時用）
           ========================================= */
        #cut-in {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 120vw; height: 250px;
            background: linear-gradient(to bottom, transparent, rgba(255,0,0,0.8) 10%, #ff0000 50%, rgba(255,0,0,0.8) 90%, transparent);
            z-index: 20; display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none;
            clip-path: polygon(0 30%, 100% 0, 100% 70%, 0 100%); /* 斜めに切り裂く形 */
        }
        .cut-in-text {
            color: #fff; font-size: min(15vw, 75px); font-weight: 900; font-style: italic;
            text-shadow: 0 0 20px #fff, 3px 3px 0 #000; letter-spacing: 5px;
            transform: skewX(-15deg) rotate(-5deg); /* 文字も少し斜めに */
        }
        .cut-in-active { animation: slashCutIn 1s cubic-bezier(0.1, 1, 0.1, 1) forwards; }
        @keyframes slashCutIn {
            0% { opacity: 0; transform: translate(-50%, -50%) scaleX(0) scaleY(0.1); filter: brightness(3); }
            10% { opacity: 1; transform: translate(-50%, -50%) scaleX(1) scaleY(0.5); filter: brightness(2); }
            20% { transform: translate(-50%, -50%) scaleX(1) scaleY(1.1); filter: brightness(1); }
            80% { opacity: 1; transform: translate(-50%, -50%) scaleX(1) scaleY(1); }
            100% { opacity: 0; transform: translate(-50%, -50%) scaleX(1.5) scaleY(0); }
        }

        /* 槍突き刺さりアニメーション */
        #spear-container {
            position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%) rotate(25deg);
            z-index: 1; pointer-events: none; opacity: 0; transform-origin: bottom center; 
        }
        .spear-body { 
            width: 14px; height: 120vh;
            background: repeating-linear-gradient(45deg, #e74c3c, #e74c3c 10px, #8e0000 10px, #8e0000 20px); 
            margin: 0 auto; box-shadow: 0 0 25px #ff0000; z-index: 2; position: relative;
        }
        .spear-fork { display: flex; justify-content: center; gap: 10px; margin-top: -5px; z-index: 1; position: relative; }
        .spear-prong { 
            width: 0; height: 0; border-left: 10px solid transparent; border-right: 10px solid transparent; 
            border-top: 250px solid #e74c3c; filter: drop-shadow(0 0 15px #ff0000); transform-origin: top center;
        }
        .prong-left { transform: rotate(4deg); }
        .prong-right { transform: rotate(-4deg); }
        
        .spear-action { 
            opacity: 1 !important; bottom: 25% !important; transform: translateX(-50%) rotate(25deg);
            animation: spearAction 0.65s linear forwards; 
        }
        @keyframes spearAction {
            0%   { bottom: 150%; opacity: 1; transform: translateX(-50%) rotate(25deg) scale(1.5); }
            20%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(25deg) scale(1); } 
            25%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            30%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            35%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            40%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            45%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            50%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            55%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            60%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            65%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            70%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            75%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            80%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            85%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(26deg); }
            90%  { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(24deg); }
            100% { bottom: 25%;  opacity: 1; transform: translateX(-50%) rotate(25deg); }
        }

        #impact-wave {
            position: absolute; bottom: 25%; left: 50%; width: 0; height: 0;
            background: transparent; border-radius: 50%; transform: translate(-50%, 50%) rotateX(70deg); 
            z-index: 0; opacity: 0; pointer-events: none;
        }
        .wave-active { animation: blastWave 0.5s ease-out forwards; }
        @keyframes blastWave {
            0% { width: 0; height: 0; opacity: 1; box-shadow: 0 0 50px 20px rgba(255, 0, 0, 0.9), inset 0 0 50px rgba(255, 255, 255, 0.9); }
            100% { width: 200vw; height: 200vw; opacity: 0; box-shadow: 0 0 150px 50px rgba(255, 0, 0, 0), inset 0 0 150px rgba(255, 255, 255, 0); }
        }

        /* テキストエフェクト */
        .result-text { 
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0); 
            width: 100vw; box-sizing: border-box; padding: 0 20px;
            font-size: min(15vw, 70px); font-weight: 900; opacity: 0; 
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            pointer-events: none; text-align: center; line-height: 1.3; 
            white-space: normal; word-break: keep-all; overflow-wrap: break-word; z-index: 5;
        }
        .result-text.show { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        
        .win-text { color: #f1c40f; text-shadow: 0 0 30px #e74c3c, 4px 4px 0 #000; font-size: min(16vw, 80px) !important; }
        .lose-text { color: #555; text-shadow: 0 0 10px #000; font-size: min(12vw, 60px) !important; }
        
        @keyframes shake { 0%, 100% { transform: translate(0,0); } 10%, 30%, 50%, 70%, 90% { transform: translate(-10px,-10px); } 20%, 40%, 60%, 80% { transform: translate(10px,10px); } }
        .shake-screen { animation: shake 0.5s; }
        @keyframes rainbow_bg { 0%{background-position:0% 82%} 50%{background-position:100% 19%} 100%{background-position:0% 82%} }
        .bg-rainbow { background: linear-gradient(124deg, #ff2400, #e81d1d, #e8b21d, #eeff00, #39ff14, #00fffb, #0047ff, #9400d3, #ff00c8, #ff2400); background-size: 1800% 1800%; animation: rainbow_bg 5s ease infinite !important; }
        
        .hidden { display: none !important; }
        .btn-container { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; z-index: 10; position: relative;}
    </style>
</head>
<body id="body">
    
    <div id="impact-wave"></div>
    <div id="spear-container">
        <div class="spear-body"></div>
        <div class="spear-fork">
            <div class="spear-prong prong-left"></div>
            <div class="spear-prong prong-right"></div>
        </div>
    </div>
    <div id="resultMessage" class="result-text"></div>

    <div id="cut-in">
        <div class="cut-in-text">逃げちゃダメだ...</div>
    </div>

    <div class="btn-container" id="btnContainer">
        <?php if ($btn_type == 0): ?>
            <div class='instruction' style='color:#000;'>気合いを入れて押せ！</div>
            <button id='StagingBtn' class='arcade-btn btn-black'>PUSH</button>
        <?php elseif ($btn_type == 1): ?>
            <div class='instruction' style='color:#ff4d4d;'>気合いを入れて押せ！</div>
            <button id='StagingBtn' class='arcade-btn btn-red'>PUSH</button>
        <?php else: ?>
            <div class='instruction' style='color:#fff; text-shadow:0 0 15px #f0f;'>確定！？</div>
            <button id='StagingBtn' class='arcade-btn btn-rainbow'>PUSH</button>
        <?php endif; ?>
        <input type="hidden" id="url" value="roar_top_t.php">
    </div>

    <audio id="snd_stop" src="../sounds/stop.mp3" preload="auto"></audio>
    <audio id="snd_win" src="../sounds/win.mp3" preload="auto"></audio>
    <audio id="snd_spear" src="../sounds/spear.mp3" preload="auto"></audio>
    <audio id="snd_impact" src="../sounds/impact.mp3" preload="auto"></audio> <script>
        const playSound = (id) => {
            const el = document.getElementById(id);
            if (el) { el.currentTime = 0; el.play().catch(e => console.log("Sound disabled")); }
        };

        const url = document.getElementById('url').value;
        const body = document.getElementById('body');
        const btnContainer = document.getElementById('btnContainer');
        const msg = document.getElementById('resultMessage');
        const cutIn = document.getElementById('cut-in');
        const StagingBtn = document.getElementById('StagingBtn');
        const spearContainer = document.getElementById('spear-container');
        const impactWave = document.getElementById('impact-wave');

        const isHit = <?= $is_hit ? 'true' : 'false'; ?>;
        const isRush = <?= $is_rush ? 'true' : 'false'; ?>;

        if (StagingBtn) {
            StagingBtn.addEventListener('click', () => {
                StagingBtn.classList.add('pressed');
                playSound('snd_stop');
                btnContainer.classList.add('hidden');

                if (isHit || isRush) {
                    // 当たり確定時、15%の確率で「復活（カットイン経由）ルート」へ
                    const isRevivalPresentation = (Math.random() < 0.15);

                    if (isRevivalPresentation) {
                        // 【復活・カットインルート】
                        msg.innerHTML = "ハズレ...";
                        msg.className = 'result-text lose-text show';
                        
                        setTimeout(() => {
                            msg.classList.remove('show');
                            body.style.background = "#000"; // ブラックアウト
                            
                            setTimeout(() => {
                                // ★カットイン発動 ＆ impact.mp3再生
                                cutIn.classList.add('cut-in-active');
                                playSound('snd_impact');
                                
                                setTimeout(() => {
                                    triggerSpearWin(); // カットインが終わる頃に槍落下へ繋ぐ
                                }, 2000); // カットイン表示後、0.9秒で槍落下
                            }, 500); // 暗転から0.5秒タメてカットイン
                        }, 4000); // 4秒だけハズレ画面を見せる

                    } else {
                        // 【即大当りルート】
                        body.style.background = "#000"; 
                        setTimeout(() => {
                            triggerSpearWin();
                        }, 500);
                    }

                } else {
                    // 【完全ハズレ】
                    msg.innerHTML = "ハズレ...";
                    msg.className = 'result-text lose-text show';
                    setTimeout(() => { window.location.href = url; }, 2000);
                }

                // 槍落下＆大当りの演出関数
                function triggerSpearWin() {
                    spearContainer.classList.add('spear-action');
                    playSound('snd_spear');
                    
                    setTimeout(() => {
                        impactWave.classList.add('wave-active');
                        body.classList.add('shake-screen');
                        
                        setTimeout(() => {
                            playSound('snd_win');
                            msg.innerHTML = isRush ? "RUSH獲得!!" : "大 当 り !!";
                            msg.className = 'result-text win-text show';
                            body.classList.add('bg-rainbow');
                            
                            setTimeout(() => { window.location.href = url; }, 3500);
                        }, 800);
                    }, 130);
                }
            });
        }
    </script>
</body>
</html>