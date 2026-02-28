<?php
session_start();

// 修正した関数ファイルを読み込む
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
$mcid = $_SESSION['login_mcid'];
$id = $_POST["id"] ?? '';
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

if (empty($id)) {
    die('不正なリクエストです。');
}

try {
    // 3. トランザクション開始
    $pdo->beginTransaction();

    // 対象の申請データを取得（本人確認を含む）
    $sql = "SELECT * FROM t_pay WHERE id = :id AND mcid = :mcid";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->execute();
    $row = $stmt->fetch();

    if (!$row) {
        $pdo->rollBack();
        die('指定された貸金データが見つかりません。');
    }

    $info = $row['info'];
    $value = $row['value'];

    // 4. ステータスチェック：infoが3（貸金中）以外はエラー
    if ($info != 3) {
        $pdo->rollBack();
        header('Location: already.php');
        exit();
    }

    // 5. 残高チェック (function.php の関数を使用)
    $never = neverSelect($mcid, $pdo);
    if ($never < $value) {
        $pdo->rollBack();
        header('Location: shortage.php');
        exit();
    }

    // 6. 返済処理：ステータスを「1（完了）」に更新
    $sql_update = "UPDATE t_pay SET info = 1 WHERE id = :id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindValue(':id', $id);
    $stmt_update->execute();

    // 7. ネバーの引き落としと履歴の保存 (function.php の関数を使用)
    // 返済なので金額はマイナス（-$value）にして渡します。
    neverUpdate($mcid, -$value, $ts, $ip, '返済', '貸金の完済', $current_session, $pdo);

    // セッションIDの更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // マイページへ戻る
    header('Location: mypage.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('返済処理中にエラーが発生しました。');
}
?>