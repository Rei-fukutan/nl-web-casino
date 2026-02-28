<?php
session_start();

// 関数ファイルを読み込む
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('DB Error');
}

// 2. データの受け取り
$mcid = $_SESSION['login_mcid'];
$unit_value = (int)($_POST["value"] ?? 0); // 1個あたりの価格（マイナス値）
$cnt = (int)($_POST["cnt"] ?? 1); // 購入個数
$name = $_POST["name"] ?? ''; // 商品名

$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

// 不正なリクエストをブロック
if ($cnt <= 0 || $unit_value >= 0 || empty($name)) {
    die('不正なリクエストです。');
}

// 合計金額の計算
$total_value = $unit_value * $cnt; // 例: -100000
$cost = abs($total_value); // 残高確認用のプラス値: 100000

// 3. 【重要】FPTショップで直接「称号」として付与するアイテムのリスト
// 左側にショップでの「商品名」、右側に「データベースの列名」を書きます。
$trophy_items = [
    'FPT' => 'trophy_800000',
    // 他の称号をfptで販売したい場合は、ここに追加するだけで自動付与されます！
    // '別の称号名' => 'trophy_XXXXXX',
];

try {
    // 4. トランザクション開始
    $pdo->beginTransaction();

    // fptの残高確認 (function.php の関数を使用)
    $fpt = fptSelect($mcid, $pdo);

    if ($fpt < $cost) {
        $pdo->rollBack();
        header('Location: shortage.php');
        exit();
    }

    // 5. 商品が「称号」か「通常アイテム」かで処理を分岐
    if (array_key_exists($name, $trophy_items)) {
        // --- ▼ 称号の自動付与処理 ▼ ---
        $trophy_column = $trophy_items[$name];
        
        // 既に所有しているかチェック
        $stmt_check = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = ?");
        $stmt_check->execute([$mcid]);
        $trophies = $stmt_check->fetch();

        if ($trophies && $trophies[$trophy_column] == 1) {
            $pdo->rollBack();
            die('この称号は既に所有しています。');
        }

        // 称号を付与（フラグを1にする）
        $sql_update = "UPDATE t_trophy SET {$trophy_column} = 1 WHERE mcid = ?";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([$mcid]);

    } else {
        // --- ▼ 通常アイテムの手動付与申請（t_buyへの登録） ▼ ---
        $division = "fpt";
        // info = 0 は「未処理」を意味します
        $sql_buy = "INSERT INTO t_buy (ts, ip, mcid, name, cnt, value, division, session, info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)";
        $stmt_buy = $pdo->prepare($sql_buy);
        $stmt_buy->execute([$ts, $ip, $mcid, $name, $cnt, $total_value, $division, $current_session]);
    }

    // 6. fptの引き落としと履歴保存 (function.php の関数を使用)
    // fptUpdate() の中で自動的に t_history にも記録が残ります
    fptUpdate($mcid, $total_value, $ts, $ip, $name, $current_session, $pdo);

    // セッション情報の更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    header('Location: buy_comp.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('購入処理中にエラーが発生しました。');
}
?>