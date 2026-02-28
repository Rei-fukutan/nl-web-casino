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
    die ('DB Error');
}   

$mcid_session = $_SESSION['login_mcid'];
$current_session = session_id();

// 2. ユーザーデータの取得とセッションチェック
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = :mcid");
$stmt->bindValue(':mcid', $mcid_session);
$stmt->execute(); 
$user = $stmt->fetch();

if (!$user || $user['session'] !== $current_session) {
    header("Location: ../login_form.php");
    exit();
}

$mcid = htmlspecialchars($user['mcid'], ENT_QUOTES, 'UTF-8');
$never = (int)$user['never'];
$fpt = (int)$user['fpt'];
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// 3. JPガチャ[絶]の総回転数（ハマり）をt_jpgt_oから取得
$sql_jp = "SELECT SUM(cnt) as total_cnt FROM t_jpgt_o";
$stmt_jp = $pdo->query($sql_jp);
$jp_data = $stmt_jp->fetch();
$cnt_sum = (int)($jp_data['total_cnt'] ?? 0);

// 現在の配当計算（10倍レート仕様）
$s_jp_payout = 6500000000 + ($cnt_sum * 10000);
$l_jp_payout = 2500000000 + ($cnt_sum * 50000);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JPガチャ[絶] - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #9b59b6; /* 絶のテーマカラー（紫） */
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: var(--bg-color); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; }
        
        .header-card { background: var(--card-bg); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; border-top: 4px solid #8e44ad; }
        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; }
        
        /* 10倍レート専用の豪華なJPカード */
        .jp-status-card { 
            background: linear-gradient(135deg, #2c3e50, #000); 
            color: #fff; border-radius: 12px; padding: 30px; 
            text-align: center; margin-bottom: 25px; 
            box-shadow: 0 10px 30px rgba(142, 68, 173, 0.4); /* 紫の光 */
            position: relative; overflow: hidden; 
        }
        .jp-status-card::before { content: "ULTIMATE"; position: absolute; top: -10px; left: -10px; font-size: 80px; font-weight: 900; opacity: 0.05; pointer-events: none; }
        
        .current-hamari { font-size: 18px; color: #e74c3c; margin-bottom: 10px; }
        .payout-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .payout-item { background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; border: 1px solid rgba(155, 89, 182, 0.5); }
        .payout-label { font-size: 13px; color: #aaa; margin-bottom: 5px; }
        .payout-value { font-size: 22px; font-weight: bold; color: #fff; }

        .btn-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .btn-gacha { background: var(--card-bg); border: 2px solid var(--border-color); border-radius: 12px; padding: 20px; cursor: pointer; transition: all 0.2s; text-align: center; }
        .btn-gacha:hover { border-color: #8e44ad; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-gacha strong { display: block; font-size: 18px; margin-bottom: 5px; color: #8e44ad; }
        .btn-gacha span { font-size: 13px; color: #777; }
        
        .btn-back { display: inline-block; padding: 10px 20px; border: 2px solid #ccc; border-radius: 6px; color: #666; text-decoration: none; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 8px; overflow: hidden; margin-bottom: 25px; }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid var(--border-color); }
        th { background-color: #f8f9fa; font-size: 13px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0;"><span class="gaming_font">JPガチャ[絶]</span></h2>
                <div style="font-size:14px; margin-top:5px;">
                    《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span>
                </div>
            </div>
            <div class="user-status">
                <div>所持N: <span style="color:#d4af37;"><?php echo number_format($never); ?></span></div>
                <div>所持fpt: <span style="color:#BE3232;"><?php echo number_format($fpt); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline">マイページ</a>
            </div>
        </div>

        <div class="jp-status-card">
            <div class="current-hamari">現在の総ハマり回数: <strong><?php echo number_format($cnt_sum); ?></strong> 回</div>
            <div class="payout-grid">
                <div class="payout-item">
                    <div class="payout-label">S JP [絶] 現在の配当</div>
                    <div class="payout-value" style="color: #4a90e2;"><?php echo number_format($s_jp_payout); ?> N</div>
                    <div style="font-size: 11px; color: #777; margin-top:5px;">+ 10,000 fpt</div>
                </div>
                <div class="payout-item">
                    <div class="payout-label">L JP [絶] 現在の配当</div>
                    <div class="payout-value" style="color: #e74c3c;"><?php echo number_format($l_jp_payout); ?> N</div>
                    <div style="font-size: 11px; color: #777; margin-top:5px;">+ 10,000 fpt</div>
                </div>
            </div>
        </div>

        <h3 style="color: #2c3e50; border-left: 4px solid #8e44ad; padding-left: 10px; margin-bottom: 15px;">当選確率・配当式</h3>
        <table>
            <tr>
                <th>種類</th>
                <th>確率</th>
                <th>配当計算式</th>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #4a90e2;">S JP</td>
                <td>0.0005%</td>
                <td>65億 + (回転数 × 1万) + 10,000fpt</td>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #e74c3c;">L JP</td>
                <td>0.0005%</td>
                <td>25億 + (回転数 × 5万) + 10,000fpt</td>
            </tr>
            <tr>
                <td style="color: #999;">ハズレ</td>
                <td>99.999%</td>
                <td>-</td>
            </tr>
        </table>

        <h3 style="color: #2c3e50; border-left: 4px solid #8e44ad; padding-left: 10px; margin-bottom: 15px;">ガチャを回す</h3>
        <div class="btn-grid">
            <form action="jpgt_o.php" method="POST">
                <input type="hidden" name="cnt" value="1">
                <button type="submit" class="btn-gacha">
                    <strong>1回</strong>
                    <span>100,000 N</span>
                </button>
            </form>
            <form action="jpgt_o.php" method="POST">
                <input type="hidden" name="cnt" value="10">
                <button type="submit" class="btn-gacha">
                    <strong>10回</strong>
                    <span>1,000,000 N</span>
                </button>
            </form>
            <form action="jpgt_o.php" method="POST">
                <input type="hidden" name="cnt" value="100">
                <button type="submit" class="btn-gacha">
                    <strong>100回</strong>
                    <span>10,000,000 N</span>
                </button>
            </form>
            <form action="jpgt_o.php" method="POST">
                <input type="hidden" name="cnt" value="1000">
                <button type="submit" class="btn-gacha">
                    <strong>1,000回</strong>
                    <span>100,000,000 N</span>
                </button>
            </form>
            <!-- <form action="jpgt_o.php" method="POST">
                <input type="hidden" name="cnt" value="10000">
                <button type="submit" class="btn-gacha">
                    <strong>10000回</strong>
                    <span>1,000,000,000 N</span>
                </button>
            </form> -->
        </div>

        <div style="text-align: center;">
            <a href="../mypage.php" class="btn-back">マイページへ戻る</a>
        </div>
    </div>
</body>
</html>