<?php
session_start();
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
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

// 2. ユーザーデータの取得
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = :mcid");
$stmt->execute([':mcid' => $mcid]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: ../login_form.php");
    exit();
}

$never = (int)$user['never'];
$fpt = (int)$user['fpt'];
$vippt = (int)$user['vippt'];
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// 3. 1倍レート スロットデータの取得
$stmt_slot = $pdo->prepare("SELECT * FROM t_slot WHERE mcid = :mcid");
$stmt_slot->execute([':mcid' => $mcid]);
$slot = $stmt_slot->fetch();

if ($slot) {
    $mode = (int)$slot['mode'];
    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $role = $slot['role'];
    $rt = (int)$slot['rt'];
    $hit = (int)$slot['hit'];
    $bonus_cnt = (int)$slot['bonus_cnt'];
    $spin_cnt = (int)$slot['spin_cnt'];
} else {
    $mode = 0;
    $situation = 0;
    $count = 0;
    $role = 'None';
    $rt = 0;
    $hit = 0;
    $bonus_cnt = 0;
    $spin_cnt = 0;
}

// 4. アクション処理（POSTに変更し、再読み込み時の二重送信を防止）
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['modeUpdate'])) {
        $mode = ($mode + 1) % 4; // 0, 1, 2, 3 をループ
        $sql = "UPDATE t_slot SET mode = :mode WHERE mcid = :mcid";
        $pdo->prepare($sql)->execute([':mode' => $mode, ':mcid' => $mcid]);
        header('Location: slot_top.php');
        exit();
    }
    if (isset($_POST['cntReset'])) {
        $sql = "UPDATE t_slot SET bonus_cnt = 0, spin_cnt = 0 WHERE mcid = :mcid";
        $pdo->prepare($sql)->execute([':mcid' => $mcid]);
        header('Location: slot_top.php');
        exit();
    }
}

// 5. 当たり（Hit）の判定と演出へのリダイレクト（描画前に処理）
if ($hit >= 1) {
    $result_list = ['1' => 10, '2' => 20, '3' => 30, '4' => 20, '5' => 20];
    $result_number = random_int(1, array_sum($result_list));
    $total_weight = 0;
    $staging = '1';

    foreach ($result_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $staging = $name;
            break;
        }
    }
    // ?session= を排除
    header('Location: slot_staging.php?staging=' . $staging);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スロット[Re] - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #e74c3c;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 4px solid var(--primary);
        }

        .user-status {
            display: flex;
            gap: 20px;
            font-weight: bold;
            font-size: 14px;
        }

        .rate-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            text-align: center;
        }

        .card-title {
            font-size: 18px;
            color: #2c3e50;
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
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .btn-outline {
            border: 2px solid #ccc;
            color: #555;
            background: transparent;
        }

        .btn-spin {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            font-size: 20px;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(192, 57, 43, 0.3);
            border-radius: 50px;
            margin-top: 15px;
        }

        .slot-display {
            background: #1a1a1a;
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 4px solid #333;
            height: 280px;
            /* ★ここで高さを固定してボタンのズレを防ぐ */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
        }

        .status-text {
            min-height: 65px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .role-text {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .payout-text {
            font-size: 18px;
            color: #2ecc71;
            margin-top: 5px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        th {
            background: #f8f9fa;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0;"><span class="metal_red">スロット[Re]</span></h2>
                <div style="font-size:14px; margin-top:5px;">《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></div>
            </div>
            <div class="user-status">
                <div>所持N: <span style="color:#d4af37;"><?php echo number_format($never); ?></span></div>
                <div>所持fpt: <span style="color:#BE3232;"><?php echo number_format($fpt); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline">マイページ</a>
            </div>
        </div>

        <div class="rate-nav">
            <span style="line-height: 35px; font-weight: bold; color: #555;">他の台へ移動:</span>
            <a href="slot_top_t.php" class="btn btn-outline" style="border-color: #9b59b6; color: #9b59b6;">4倍レート [Re・改]</a>
            <a href="slot_top_o.php" class="btn btn-outline" style="border-color: #e67e22; color: #e67e22;">10倍レート [Re・絶]</a>
        </div>

        <div class="card">
            <div class="slot-display">
                <div class="status-text">
                    <?php
                    if ($situation == 1) echo "<div><span class=\"cold\" style=\"font-size:22px;\"><b>リプレイ確変中</b></span></div><div class=\"cold\">残 : " . (30 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 2) echo "<div><span class=\"hot\" style=\"font-size:22px;\"><b>CZ : 5G以内に規定役を引け！</b></span></div><div class=\"hot\">残 : " . (5 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 3) echo "<div><span class=\"rainbowanimation\" style=\"font-size:22px;\"><b>リプレイ確変中</b></span></div><div class=\"rainbowanimation\">残 : ∞G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 4) echo "<div><span class=\"gaming\" style=\"font-size:22px;\"><b>レギュラーボーナス</b></span></div><div class=\"rainbow_font\">残 : " . (10 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 5) echo "<div><span class=\"gaming\" style=\"font-size:22px;\"><b>リーフィンドーボーナス</b></span></div><div class=\"rainbow_font\">残 : " . (22 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 6) echo "<div><span class=\"gaming\" style=\"font-size:22px;\"><b>ダストロックボーナス</b></span></div><div class=\"rainbow_font\">残 : " . (18 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 7) echo "<div><span class=\"gaming\" style=\"font-size:22px;\"><b>書物の怨念ボーナス</b></span></div><div class=\"rainbow_font\">残 : " . (14 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    if ($situation == 8) echo "<div><span class=\"gaming\" style=\"font-size:22px;\"><b>Voidボーナス</b></span></div><div class=\"rainbow_font\">残 : " . (100 - $count) . "G</div><hr style=\"border-color:#333; width:100%; margin:10px 0 0 0;\">";
                    ?>
                </div>

                <div class="role-text">
                    <div>
                        <?php
                        // ★ここはファイルごとに元の配当額のままにしてください★
                        if ($role == "None")   echo '<span style="color:#888;">ハズレ</span>';
                        if ($role == "Bell")   echo '<span style="color:#119999;">ベル</span><br><span class="payout-text">+600,000 N</span>';
                        if ($role == "Replay") echo '<span style="color:#4a90e2;">リプレイ</span><br><span style="color:#4a90e2; font-size:18px;">1 more</span>';
                        if ($role == "Melon")  echo '<span style="color:#2ecc71;">スイカ</span><br><span class="payout-text">+600,000 N</span>';
                        if ($role == "Cherry") echo '<span style="color:#e74c3c;">チェリー</span><br><span class="payout-text">+400,000 N</span>';
                        if ($role == "B_Bell") echo '<span style="color:#11ffff;">ボーナスベル</span><br><span class="payout-text">+1,400,000 N</span><br><span style="color:#e74c3c; font-size:16px;">+1 fpt</span>';
                        if ($role == "B_Void") echo '<span class="gaming">Voidボーナス 昇格</span>';
                        if ($role == "B_GPlus") echo '<span class="gaming">+10G</span>';
                        ?>
                    </div>
                </div>

                <div style="font-size: 14px; color: #888;">
                    現在回転数: <span style="color:#fff; font-weight:bold; font-size:18px;"><?php echo $count; ?></span> 回転
                </div>
            </div>

            <p style="color: #666; font-weight: bold; margin: 0;">1回 300,000 N</p>
            <form action="slot.php" method="POST" style="margin:0;">
                <button type="submit" class="btn btn-spin">SPIN !!</button>
            </form>
        </div>

        <div class="card">
            <h3 class="card-title">演出頻度変更</h3>
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                <div style="font-size: 18px; font-weight: bold;">
                    現在のモード:
                    <?php
                    if ($mode == 0) echo '<span style="color:#333;">多</span>';
                    if ($mode == 1) echo '<span style="color:#4a90e2;">中</span>';
                    if ($mode == 2) echo '<span style="color:#2ecc71;">少</span>';
                    if ($mode == 3) echo '<span style="color:#e74c3c;">極少</span>';
                    ?>
                </div>
                <form action="slot_top.php" method="POST" style="margin: 0;">
                    <button type="submit" name="modeUpdate" class="btn btn-outline">モード切替</button>
                </form>
            </div>
            <p style="text-align: left; color: #666; font-size: 14px; margin: 0; line-height: 1.5;">
                <?php
                if ($mode == 0) echo "演出が頻繁に発生するので、どこで当たるか分からない！？<br>常にワクワクしたい人におすすめです！";
                if ($mode == 1) echo "程よい演出頻度で、演出色に応じてドキドキできるモードです。<br>演出色を見てドキドキしたい人におすすめです！";
                if ($mode == 2) echo "演出が発生したら小チャンス！？<br>ここぞという時に集中したい人におすすめです！";
                if ($mode == 3) echo "演出発生で大チャンス！！<br>ハズレ煽りを無くしたい人におすすめです！";
                ?>
            </p>
        </div>

        <div class="card">
            <h3 class="card-title">カチカチくん (データカウンター)</h3>
            <?php if (permissionCheck($mcid, "re_cntmemory", $pdo) == 1): ?>
                <table>
                    <tr>
                        <th>ボーナス回数</th>
                        <th>通常時SPIN回数</th>
                        <th>ボーナス合算確率</th>
                    </tr>
                    <tr>
                        <td style="font-size: 18px; font-weight:bold; color: var(--primary);"><?php echo $bonus_cnt; ?> 回</td>
                        <td style="font-size: 18px; font-weight:bold;"><?php echo $spin_cnt; ?> 回</td>
                        <td style="font-size: 18px; font-weight:bold;">
                            <?php
                            if ($bonus_cnt == 0) echo "0 / " . $spin_cnt;
                            else echo "1 / " . sprintf('%.1f', $spin_cnt / $bonus_cnt);
                            ?>
                        </td>
                    </tr>
                </table>
                <form action="slot_top.php" method="POST" style="text-align: right; margin:0;">
                    <button type="submit" name="cntReset" class="btn btn-outline" onclick="return confirm('カチカチくんをリセットしますか？');">リセット</button>
                </form>
            <?php else: ?>
                <div style="color: #c0392b; font-weight: bold; padding: 20px; background: #fadbd8; border-radius: 8px;">
                    この機能を使うにはVIP SHOPで「スロット[Re]カチカチくん」を購入する必要があります。
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>

</html>