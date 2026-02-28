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

// 2. ユーザーデータの取得
$stmt = $pdo->prepare("SELECT * FROM t_user WHERE mcid = :mcid");
$stmt->bindValue(':mcid', $mcid_session);
$stmt->execute(); 
$user = $stmt->fetch();

if (!$user || $user['session'] !== $current_session) {
    header("Location: ../login_form.php");
    exit();
}

// 表示用変数
$mcid = htmlspecialchars($user['mcid']);
$never = (int)$user['never'];
$fpt = (int)$user['fpt'];
$vippt = (int)$user['vippt'];
$set_trophy = $user['set_trophy'];
$name_span = htmlspecialchars($user['name_span']);

// 3. 称号の所有・解放状況を取得
$stmt_t = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = :mcid");
$stmt_t->bindValue(':mcid', $mcid_session);
$stmt_t->execute();
$trophies = $stmt_t->fetch();

// ショップに並ぶ称号の定義リスト (内部ID => [表示名, クラス, 価格, 解放条件テキスト, 解放フラグ値])
$shop_items = [
    'trophy_100002' => ['name' => '先行プレイヤー', 'class' => 'preview-green', 'price' => 0, 'condition' => '先行特典', 'required_val' => 2],
    'trophy_200000' => ['name' => 'ギャンブラー', 'class' => '', 'price' => 1000000, 'condition' => '誰でも購入可能', 'required_val' => 0],
    'trophy_300000' => ['name' => 'S JP', 'class' => 'cold', 'price' => 10000000, 'condition' => 'S JP 当選', 'required_val' => 2],
    'trophy_300001' => ['name' => 'L JP', 'class' => 'hot', 'price' => 10000000, 'condition' => 'L JP 当選', 'required_val' => 2],
    'trophy_300002' => ['name' => 'JPの支配者', 'class' => 'gold', 'price' => 20000000, 'condition' => 'JPガチャ 一撃15億以上', 'required_val' => 2],
    'trophy_400000' => ['name' => '一等星', 'class' => 'gold', 'price' => 20000000, 'condition' => '宝くじ 1等当選', 'required_val' => 2],
    'trophy_500000' => ['name' => 'Void', 'class' => 'purple', 'price' => 20000000, 'condition' => 'スロット[Re] Void当選', 'required_val' => 2],
    'trophy_500004' => ['name' => 'Out Void', 'class' => 'purple', 'price' => 30000000, 'condition' => 'スロット[Re・改] Void当選', 'required_val' => 2],
    'trophy_500001' => ['name' => 'True Void', 'class' => 'metal_purple', 'price' => 50000000, 'condition' => 'スロット[Re・絶] Void当選', 'required_val' => 2],
    'trophy_500002' => ['name' => '我に従え', 'class' => 'metal_darkpurple', 'price' => 30000000, 'condition' => 'スロット[Curse] Heaven Zone 当選', 'required_val' => 2],
    'trophy_500005' => ['name' => 'オレンジ君', 'class' => 'metal_darkpurple', 'price' => 50000000, 'condition' => 'スロット[Curse・改] Heaven Zone 当選', 'required_val' => 2],
    'trophy_500003' => ['name' => '絶対遵守', 'class' => 'gaming_font', 'price' => 100000000, 'condition' => '[絶] Heaven Zone当選', 'required_val' => 2],
    'trophy_600000' => ['name' => '逃げちゃダメだ', 'class' => 'roar', 'price' => 20000000, 'condition' => 'チャンパチ[ロアー] 一撃3億以上', 'required_val' => 2],
    'trophy_600002' => ['name' => 'あんたバカァ？', 'class' => 'roar', 'price' => 50000000, 'condition' => 'チャンパチ[ロアー・改] 一撃12億以上', 'required_val' => 2],
    'trophy_600001' => ['name' => '未来への咆哮', 'class' => 'gaming_font', 'price' => 100000000, 'condition' => 'チャンパチ[ロアー・絶] 一撃30億以上', 'required_val' => 2],
    'trophy_700000' => ['name' => '50億円欲しい！', 'class' => 'gold', 'price' => 50000000, 'condition' => 'ネバーガチャ 50億N 当選', 'required_val' => 2],
    'trophy_700001' => ['name' => 'マナサプライヤー', 'class' => 'metal_purple', 'price' => 30000000, 'condition' => 'マナサプライヤーガチャ マナサプライヤーⅡ 当選', 'required_val' => 2],
    'trophy_700002' => ['name' => '一石三鳥', 'class' => 'metal_red', 'price' => 10000000, 'condition' => 'ジュエリーガチャ ジュエリー3個 当選', 'required_val' => 2],
    'trophy_900000' => ['name' => 'Administrator', 'class' => 'rainbowanimation', 'price' => 0, 'condition' => '管理者専用', 'required_val' => 2]
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>称号SHOP - Webカジノ</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary: #4a90e2;
            --gold: #d4af37;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --border-color: #eaeaea;
        }
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: var(--bg-color); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; }
        .header-card { background: var(--card-bg); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .user-status { display: flex; gap: 20px; font-weight: bold; font-size: 14px; }
        .status-val { color: var(--gold); }
        
        .shop-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .trophy-card { background: var(--card-bg); border-radius: 12px; padding: 20px; border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s; }
        .trophy-card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
        .trophy-name { font-size: 18px; font-weight: bold; margin-bottom: 10px; display: block; }
        .trophy-info { font-size: 13px; color: #777; margin-bottom: 15px; }
        .price-tag { font-size: 16px; font-weight: bold; color: #e74c3c; margin-bottom: 15px; }
        
        .btn { display: block; width: 100%; padding: 10px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; }
        .btn-buy { background: var(--primary); color: white; }
        .btn-buy:hover { opacity: 0.9; }
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        
        .preview-green { color: #22ff22; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div>
                <h2 style="margin:0;">称号SHOP</h2>
                <div style="font-size:14px; margin-top:5px;">
                    《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span>
                </div>
            </div>
            <div class="user-status">
                <div>所持N: <span class="status-val"><?php echo number_format($never); ?></span></div>
                <a href="../mypage.php" class="btn btn-outline" style="padding: 5px 15px;">戻る</a>
            </div>
        </div>

        <div class="shop-grid">
            <?php
            foreach ($shop_items as $id => $data) {
                // 解放条件を満たしているかチェック (フラグが $data['required_val'] と一致するか)
                if (isset($trophies[$id]) && $trophies[$id] == $data['required_val']) {
                    ?>
                    <div class="trophy-card">
                        <div>
                            <span class="trophy-name <?php echo $data['class']; ?>"><?php echo $data['name']; ?></span>
                            <div class="trophy-info">条件: <?php echo $data['condition']; ?></div>
                            <div class="price-tag"><?php echo number_format($data['price']); ?> N</div>
                        </div>
                        <form action="trophy_buy.php" method="POST">
                            <input type="hidden" name="change_trophy" value="<?php echo $id; ?>">
                            <input type="hidden" name="info" value="<?php echo $data['name']; ?>">
                            <input type="hidden" name="value" value="<?php echo -$data['price']; ?>">
                            <button type="submit" class="btn btn-buy">購入する</button>
                        </form>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</body>
</html>