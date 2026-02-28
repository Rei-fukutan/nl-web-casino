<?php
session_start();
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

// 2. ユーザーデータの取得と重複ログインチェック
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
$vippt = (int)$user['vippt'];
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span'], ENT_QUOTES, 'UTF-8');

// ★追加: 称号の所有状況を取得（すでに持っている称号を非表示にするため）
$stmt_t = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = :mcid");
$stmt_t->bindValue(':mcid', $mcid_session);
$stmt_t->execute();
$trophies = $stmt_t->fetch();

// ★追加: fptショップで販売する称号名とデータベースのカラム名のマッピング
$fpt_trophy_map = [
    'FPT' => 'trophy_800000'
];

// 3. ショップアイテムの定義リスト
$shop_items = [
    ['category' => '素材', 'name' => 'ファリーソウル', 'max' => 128, 'price' => 15, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => 'ガーディアンの目玉', 'max' => 20, 'price' => 20, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => '白き鱗', 'max' => 20, 'price' => 200, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => 'デコッテ', 'max' => 20, 'price' => 150, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => 'エノキコックス', 'max' => 64, 'price' => 20, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => '氷雷水晶', 'max' => 15, 'price' => 75, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => '邪悪な金属', 'max' => 5, 'price' => 400, 'color' => '#e67e22'],
    // ['category' => '素材', 'name' => 'カオススパイン', 'max' => 20, 'price' => 10, 'color' => '#e67e22'],
    ['category' => '強化結晶', 'name' => 'オフェンシブジュエリー', 'max' => 16, 'price' => 1000, 'color' => '#9b59b6'],
    // ['category' => '強化結晶', 'name' => 'フェニックスオパール', 'max' => 3, 'price' => 300, 'color' => '#9b59b6'],
    // ['category' => '強化結晶', 'name' => '風妖石', 'max' => 3, 'price' => 300, 'color' => '#9b59b6'],
    // ['category' => '特典', 'name' => '経験値ブースト 1.2倍', 'max' => 64, 'price' => 10, 'color' => '#3498db'],
    // ['category' => '特典', 'name' => '経験値ブースト 1.5倍', 'max' => 5, 'price' => 2000, 'color' => '#3498db'],
    // ['category' => '特典', 'name' => 'ネバークリスタル', 'max' => 64, 'price' => 12, 'color' => '#3498db'],
    // ['category' => 'イベント', 'name' => 'バディキャンディ 64個', 'max' => 9, 'price' => 200, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => 'シャッティンチョコレート 64個', 'max' => 9, 'price' => 150, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => 'メルプンクッキー 64個', 'max' => 9, 'price' => 150, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => 'バメルシャードケーキ', 'max' => 9, 'price' => 150, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => 'カボチャの被り物', 'max' => 5, 'price' => 100, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => '深淵の輝石', 'max' => null, 'price' => 10, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => '虚空への鍵', 'max' => null, 'price' => 50, 'color' => '#2ecc71'],
    ['category' => 'イベント', 'name' => '1000人記念花火', 'max' => 1, 'price' => 80000, 'color' => '#2ecc71'],
    ['category' => 'イベント', 'name' => '2000人記念花火', 'max' => 1, 'price' => 50000, 'color' => '#2ecc71'],
    ['category' => 'イベント', 'name' => 'マナサプライヤーⅠ', 'max' => 1, 'price' => 100000, 'color' => '#2ecc71'],
    ['category' => 'イベント', 'name' => 'マナサプライヤーⅡ', 'max' => 1, 'price' => 100000, 'color' => '#2ecc71'],
    // ['category' => 'イベント', 'name' => '雨粒', 'max' => 128, 'price' => 40, 'color' => '#2ecc71'],
    ['category' => '称号', 'name' => 'FPT', 'max' => 1, 'price' => 100, 'color' => '#f1c40f']
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fpt SHOP - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #c0392b;
            --primary-hover: #e74c3c;
            --fpt-color: #BE3232;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: var(--bg-color); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; }
        .header-card { background: var(--card-bg); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; }
        .btn { display: inline-block; padding: 10px 15px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; }
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: var(--primary); color: white; }
        .btn-buy { background: var(--primary); color: white; }
        .btn-buy:hover { background: var(--primary-hover); }
        
        .exchange-card { background: var(--card-bg); border-radius: 12px; padding: 20px; border: 1px solid var(--border-color); margin-bottom: 25px; }
        .exchange-card input[type="number"] { padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100px; margin-right: 10px; }
        
        .alert-box { background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; border: 1px solid #ffeeba; margin-bottom: 25px; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background-color: #f8f9fa; color: #333; font-weight: bold; }
        tr:last-child td { border-bottom: none; }
        
        .item-category { font-weight: bold; padding: 4px 8px; border-radius: 4px; color: white; font-size: 12px; display: inline-block; }
        .item-price { color: var(--fpt-color); font-weight: bold; }
        .buy-form { display: flex; align-items: center; gap: 10px; margin: 0; }
        .buy-form input[type="number"] { width: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0; color: var(--primary);">fpt SHOP</h2>
                <div style="font-size:14px; margin-top:5px;">
                    《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span>
                </div>
            </div>
            <div class="user-status">
                <div>所持N: <span style="color:#d4af37;"><?php echo number_format($never); ?></span></div>
                <div>所持fpt: <span style="color:var(--fpt-color);"><?php echo number_format($fpt); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline" style="padding: 5px 15px;">戻る</a>
            </div>
        </div>

        <div class="exchange-card">
            <h3 style="margin-top:0; color: #2c3e50;">fpt換金</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
                アイテムが不要な場合は、1fpt を 100,000 N に換金できます。<br>
                換金後の返却は受け付けておりませんのでご注意ください。
            </p>
            <form action="fpt_exchange.php" method="POST" style="margin:0; display:flex; align-items:center;">
                <input type="number" name="cnt" required min="1" max="<?php echo $fpt; ?>" placeholder="換金数">
                <input type="hidden" name="mcid" value="<?php echo $mcid; ?>">
                <button type="submit" class="btn btn-buy" style="background-color:#d4af37;">ネバーに換金する</button>
            </form>
        </div>

        <div class="alert-box">
            <strong>【注意事項】</strong><br>
            ※数に限りがあるため、一部アイテムには個数制限があります。<br>
            制限を超えて申請された場合は受理されない場合がございますのでご注意ください。<br>
            相場や在庫の変動により価格が変わる場合がございます。
        </div>

        <h3 style="color: #2c3e50;">購入可能アイテム</h3>
        <div style="overflow-x: auto; margin-bottom: 30px;">
            <table>
                <tr>
                    <th>カテゴリー</th>
                    <th>アイテム名</th>
                    <th>個数制限</th>
                    <th>値段</th>
                    <th>購入</th>
                </tr>
                <?php foreach ($shop_items as $item): ?>
                    <?php
                    // ★追加: 称号の場合、すでに所有していたらスキップ（表示しない）
                    if ($item['category'] === '称号' && isset($fpt_trophy_map[$item['name']])) {
                        $trophy_col = $fpt_trophy_map[$item['name']];
                        // $trophies が存在し、対象の称号フラグが 1 の場合は一覧に出さない
                        if ($trophies && $trophies[$trophy_col] == 1) {
                            continue; 
                        }
                    }
                    ?>
                <tr>
                    <td>
                        <span class="item-category" style="background-color: <?php echo $item['color']; ?>;">
                            <?php echo $item['category']; ?>
                        </span>
                    </td>
                    <td style="font-weight: bold;"><?php echo $item['name']; ?></td>
                    <td style="color: #777; font-size: 14px;">
                        <?php echo $item['max'] === null ? '制限なし' : $item['max'] . '個'; ?>
                    </td>
                    <td class="item-price"><?php echo number_format($item['price']); ?> fpt</td>
                    <td>
                        <form action="shop_buy.php" method="POST" class="buy-form">
                            <input type="number" name="cnt" required min="1" <?php if($item['max'] !== null) echo 'max="'.$item['max'].'"'; ?> value="1">
                            <input type="hidden" name="value" value="<?php echo -$item['price']; ?>">
                            <input type="hidden" name="name" value="<?php echo $item['name']; ?>">
                            <button type="submit" class="btn btn-buy" style="padding: 8px 15px;">申請</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <h3 style="color: #2c3e50;">未完了の購入申請</h3>
        <div style="overflow-x: auto;">
            <table>  
                <tr>
                    <th>申請ID</th>
                    <th>アイテム</th>
                    <th>個数</th>
                    <th>支払額</th>
                    <th>申請時刻</th>
                    <th>取消</th>
                </tr>
                <?php
                $sql = "SELECT * FROM t_buy WHERE mcid = :mcid AND info = 0 ORDER BY id DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':mcid', $mcid);
                $stmt->execute();

                $has_request = false;
                while ($row = $stmt->fetch()) {
                    $has_request = true;
                    $id = htmlspecialchars($row['id']);
                    $name = htmlspecialchars($row['name']);
                    $cnt = htmlspecialchars($row['cnt']);
                    $value = htmlspecialchars($row['value']);
                    $ts = htmlspecialchars($row['ts']);
                    ?>
                    <tr>
                        <td>#<?php echo $id; ?></td>
                        <td style="font-weight: bold;"><?php echo $name; ?></td>
                        <td><?php echo $cnt; ?> 個</td>
                        <td style="color: var(--fpt-color);"><?php echo number_format(abs($value)); ?> fpt</td>
                        <td style="font-size: 14px; color: #777;"><?php echo $ts; ?></td>
                        <td>
                            <form action="buy_cancel.php" method="POST" style="margin: 0;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="btn" style="background-color: #95a5a6; padding: 5px 10px;">取消</button>
                            </form>
                        </td>
                    </tr>
                    <?php
                }
                if (!$has_request) {
                    echo '<tr><td colspan="6" style="text-align:center; color:#777;">現在、未処理の申請はありません。</td></tr>';
                }
                ?>
            </table>
        </div>
        
    </div>
</body>
</html>