<?php
session_start();

// 関数ファイルを読み込む
include 'function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('DB Error');
}

// 2. データの受け取り
$mcid = $_SESSION['login_mcid']; // 送信者はセッションから特定
$partner = $_POST["partner"] ?? ''; // 送金相手
$value = (int)($_POST["value"] ?? 0); // 送金額
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id(); // 履歴用に現在のセッションIDを取得

// 自分自身への送金チェック
if ($mcid === $partner) {
    die('自分自身にネバーを譲渡することはできません。');
}

if ($value <= 0) {
    die('不正な金額です。');
}

try {
    // 3. トランザクション開始（送金元と送金先の整合性を守る）
    $pdo->beginTransaction();

    // 自分の残高確認（function.php の関数を使用）
    $never = neverSelect($mcid, $pdo);

    if ($never < $value) {
        $pdo->rollBack();
        header('Location: shortage.php'); // 残高不足
        exit();
    }

    // 相手が存在するか確認
    $stmt = $pdo->prepare("SELECT mcid FROM t_user WHERE mcid = ?");
    $stmt->execute([$partner]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        die('送金相手（MCID）が見つかりません。正確に入力してください。');
    }

    // 4. & 5. & 6. 送金・受取処理と履歴保存（function.php の関数を使用）
    
    // 自分（送金者）のネバーを減らし、履歴を残す
    neverUpdate($mcid, -$value, $ts, $ip, '送金', $partner, $current_session, $pdo);

    // 相手（受取者）のネバーを増やし、履歴を残す
    neverUpdate($partner, $value, $ts, $ip, '受取', $mcid, $current_session, $pdo);

    // セッションIDの更新（function.php の関数を使用）
    sessionUpdate($mcid, $pdo);

    // 7. すべて成功したら確定
    $pdo->commit();

    // 完了ページへ（URLからsessionを削除）
    header('Location: take_completion.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('送金処理中にエラーが発生しました。');
}
?>