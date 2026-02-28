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

// 3. 各種所有状況（名前色・称号・権限）の取得
$stmt_namespan = $pdo->prepare("SELECT * FROM t_namespan WHERE mcid = ?");
$stmt_namespan->execute([$mcid]);
$namespans = $stmt_namespan->fetch();

$stmt_trophy = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = ?");
$stmt_trophy->execute([$mcid]);
$trophies = $stmt_trophy->fetch();

$stmt_perm = $pdo->prepare("SELECT * FROM t_permission WHERE mcid = ?");
$stmt_perm->execute([$mcid]);
$permissions = $stmt_perm->fetch();

// 4. VIPショップアイテムの定義リスト
// table: どのデータベースのテーブルで管理されているか
$vip_items = [
    [
        'id' => 'namespan_01', 'table' => 't_namespan', 'category' => '名前色',
        'display' => '<span class="vip">' . $mcid . '</span>', 'price' => 500, 'info' => 'VIP'
    ],
    [
        'id' => 'namespan_02', 'table' => 't_namespan', 'category' => '名前色',
        'display' => '<span class="gold">' . $mcid . '</span>', 'price' => 5000, 'info' => 'gold'
    ],
    [
        'id' => 'namespan_03', 'table' => 't_namespan', 'category' => '名前色',
        'display' => '<span class="gaming_font">' . $mcid . '</span>', 'price' => 10000, 'info' => 'gaming_font'
    ],
    [
        'id' => 'trophy_900001', 'table' => 't_trophy', 'category' => '称号',
        'display' => '<span class="vip"><b>VIP</b></span>', 'price' => 500, 'info' => 'VIP'
    ],
    [
        'id' => 'trophy_900002', 'table' => 't_trophy', 'category' => '称号',
        'display' => '<span class="gold"><b>Premium</b></span>', 'price' => 5000, 'info' => 'Premium'
    ],
    [
        'id' => 'trophy_900003', 'table' => 't_trophy', 'category' => '称号',
        'display' => '<span class="gaming_font"><b>諭吉の一撃</b></span>', 'price' => 10000, 'info' => '諭吉の一撃'
    ],
    [
        'id' => 're_cntmemory', 'table' => 't_permission', 'category' => '拡張機能',
        'display' => '<span class="metal_red">スロット[Re]カチカチくん</span>', 'price' => 1000, 'info' => 'スロット[Re]カチカチくん'
    ]
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP SHOP - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #8e44ad;
            --primary-hover: #9b59b6;
            --vippt-color: #5555BE;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: var(--bg-color); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; }
        
        .header-card { background: var(--card-bg); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; border-top: 4px solid var(--primary); }
        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; }
        
        .btn { display: inline-block; padding: 10px 15px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; }
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: var(--primary); color: white; }
        .btn-buy { background: var(--primary); color: white; transition: background 0.2s; }
        .btn-buy:hover { background: var(--primary-hover); }
        
        table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background-color: #f8f9fa; color: #333; font-weight: bold; }
        tr:last-child td { border-bottom: none; }
        
        .item-category { font-weight: bold; padding: 4px 8px; border-radius: 4px; color: white; font-size: 12px; display: inline-block; }
        .cat-namespan { background-color: #e67e22; }
        .cat-trophy { background-color: #f1c40f; color: #333; }
        .cat-perm { background-color: #e74c3c; }
        
        .item-price { color: var(--vippt-color); font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0; color: var(--primary);"><span class="vip">VIP SHOP</span></h2>
                <div style="font-size:14px; margin-top:5px;">
                    《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span>
                </div>
            </div>
            <div class="user-status">
                <div>所持N: <span style="color:#E6DC00;"><?php echo number_format($never); ?></span></div>
                <div>所持fpt: <span style="color:#BE3232;"><?php echo number_format($fpt); ?></span></div>
                <div>所持VIPpt: <span style="color:var(--vippt-color);"><?php echo number_format($vippt); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline" style="padding: 5px 15px;">戻る</a>
            </div>
        </div>

        <h3 style="color: #2c3e50; border-left: 4px solid var(--primary); padding-left: 10px;">購入可能アイテム</h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
            ※既に所有しているアイテムや機能は一覧に表示されません。
        </p>
        
        <div style="overflow-x: auto; margin-bottom: 30px;">
            <table>
                <tr>
                    <th>カテゴリー</th>
                    <th>詳細（プレビュー）</th>
                    <th>値段</th>
                    <th>購入</th>
                </tr>
                <?php 
                $has_items = false;
                foreach ($vip_items as $item): 
                    // 所有状況のチェック
                    $is_owned = false;
                    if ($item['table'] === 't_namespan') {
                        $is_owned = isset($namespans[$item['id']]) && $namespans[$item['id']] == 1;
                    } elseif ($item['table'] === 't_trophy') {
                        $is_owned = isset($trophies[$item['id']]) && $trophies[$item['id']] == 1;
                    } elseif ($item['table'] === 't_permission') {
                        $is_owned = isset($permissions[$item['id']]) && $permissions[$item['id']] == 1;
                    }

                    // 所有している場合は表示をスキップ
                    if ($is_owned) {
                        continue;
                    }
                    $has_items = true;

                    // カテゴリバッジのクラス名判定
                    $cat_class = '';
                    if ($item['category'] == '名前色') $cat_class = 'cat-namespan';
                    else if ($item['category'] == '称号') $cat_class = 'cat-trophy';
                    else $cat_class = 'cat-perm';
                ?>
                <tr>
                    <td>
                        <span class="item-category <?php echo $cat_class; ?>">
                            <?php echo $item['category']; ?>
                        </span>
                    </td>
                    <td style="font-size: 18px;"><?php echo $item['display']; ?></td>
                    <td class="item-price"><?php echo number_format($item['price']); ?> VIPpt</td>
                    <td>
                        <form action="vipshop_buy.php" method="POST" style="margin: 0;">
                            <input type="hidden" name="buy_content" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="info" value="<?php echo htmlspecialchars($item['info'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="value" value="-<?php echo $item['price']; ?>">
                            <button type="submit" class="btn btn-buy" style="padding: 8px 15px;">購入</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (!$has_items): ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:#777; padding: 30px;">
                        現在購入可能なアイテムはありません。（全て所有済みです）
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
    </div>
</body>
</html>